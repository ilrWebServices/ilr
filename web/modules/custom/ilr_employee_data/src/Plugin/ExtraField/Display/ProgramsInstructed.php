<?php

namespace Drupal\ilr_employee_data\Plugin\ExtraField\Display;

use Drupal\Core\Datetime\DrupalDateTime;
use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\extra_field\Plugin\ExtraFieldDisplayBase;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\datetime\Plugin\Field\FieldType\DateTimeItemInterface;
use Drupal\extra_field\Attribute\ExtraFieldDisplay;
use Symfony\Component\DependencyInjection\ContainerInterface;

#[ExtraFieldDisplay(
  id: 'ilr_programs_instructed',
  label: new TranslatableMarkup('Programs instructed'),
  bundles: ['persona.ilr_employee'],
  visible: TRUE,
)]
class ProgramsInstructed extends ExtraFieldDisplayBase implements ContainerFactoryPluginInterface {

  use StringTranslationTrait;

  public function __construct(
    array $configuration,
    string $plugin_id,
    mixed $plugin_definition,
    protected EntityTypeManagerInterface $entityTypeManager,
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('entity_type.manager')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function view(ContentEntityInterface $entity) {
    $build = [];
    $netid = $entity->field_netid->value;

    if (empty($netid)) {
      return $build;
    }

    $participant_ids = $this->entityTypeManager->getStorage('node')->getQuery()
      ->accessCheck(TRUE)
      ->condition('type', 'participant')
      ->condition('status', 1)
      ->condition('field_instructor.entity:node.field_instructor_remote_id', $netid)
      ->execute();

    if (empty($participant_ids)) {
      return $build;
    }

    $participants = $this->entityTypeManager->getStorage('node')->loadMultiple($participant_ids);

    $build['programs'] = [
      '#type' => 'container',
      '#attributes' => ['class' => ['profile__programs-instructed']],
      '#cache' => ['tags' => ['node_list:particpants', 'node_list:instructor', 'node_list:class', 'node_list:course']],
      'title' => [
        '#type' => 'html_tag',
        '#tag' => 'h3',
        '#value' => $this->t('Professional Education Courses'),
        '#attributes' => ['class' => ['cu-heading']],
      ],
      'items' => [
        '#theme' => 'item_list__programs_instructed',
        '#items' => [],
      ],
    ];

    $now = new DrupalDateTime('now', DateTimeItemInterface::STORAGE_TIMEZONE);

    foreach ($participants as $participant_node) {
      $class = $participant_node->field_class->entity;

      if (empty($class)) {
        continue;
      }

      if ($class->field_date_start->isEmpty() || $class->field_date_start->date < $now) {
        continue;
      }

      $course = $class->field_course->entity;

      if (empty($course) || !$course->isPublished()) {
        continue;
      }

      if ($course->classes->count() === 0) {
        continue;
      }

      $build['programs']['items']['#items'][$course->id()] = $course->toLink(NULL, 'canonical', [
        'attributes' => [
          'class' => ['profile__programs-instructed-item-link'],
        ],
      ])->toRenderable();
    }

    if (empty($build['programs']['items']['#items'])) {
      return [];
    }

    usort($build['programs']['items']['#items'], fn($a, $b) => $a['#title'] <=> $b['#title']);

    return $build;
  }

}
