<?php

namespace Drupal\ilr\Plugin\WebformVariant;

use Drupal\Core\Form\FormStateInterface;
use Drupal\webform\Plugin\WebformVariantBase;
use Drupal\webform\WebformInterface;

/**
 * Webform Behavior variant.
 *
 * @WebformVariant(
 *   id = "behavior",
 *   label = @Translation("Behavior"),
 *   category = @Translation("Behavior"),
 *   description = @Translation("Webform variant for behaviors."),
 * )
 */
final class BehaviorVariant extends WebformVariantBase {

  /**
   * {@inheritdoc}
   */
  public function defaultConfiguration() {
    return [
      'behavior_type' => 'element_reveal',
      'reveal_button_label' => 'Sign me up!',
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function buildConfigurationForm(array $form, FormStateInterface $form_state) {
    $form['behavior'] = [
      '#type' => 'fieldset',
      '#title' => $this->t('Behavior settings'),
    ];
    $form['behavior']['behavior_type'] = [
      '#type' => 'select',
      '#title' => $this->t('Behavior type'),
      '#options' => [
        'element_reveal' => $this->t('Element reveal'),
      ],
      '#empty_value' => '',
      '#default_value' => $this->configuration['behavior_type'],
      '#parents' => ['settings', 'behavior_type'],
    ];
    $form['behavior']['reveal_button_label'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Reveal button label'),
      '#parents' => ['settings', 'reveal_button_label'],
      '#default_value' => $this->configuration['reveal_button_label'],
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function submitConfigurationForm(array &$form, FormStateInterface $form_state) {
    $this->configuration = $form_state->getValues();
  }

}
