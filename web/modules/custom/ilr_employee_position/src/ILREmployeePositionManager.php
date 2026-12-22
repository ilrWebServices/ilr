<?php

namespace Drupal\ilr_employee_position;

use Drupal\Core\Entity\EntityTypeManager;

/**
 * The collection content manager service.
 */
class ILREmployeePositionManager {

  /**
   * CollectionContentManager constructor.
   */
  public function __construct(
    protected EntityTypeManager $entityTypeManager) {
  }

  public function getEmployeePositions(int $pid): array {
    $position_storage = $this->entityTypeManager->getStorage('ilr_employee_position');
    $positions = [];

    $position_query = $position_storage->getQuery()
      ->accessCheck(FALSE)
      ->condition('persona', $pid)
      ->condition('status', 1)
      ->sort('weight')
      ->sort('primary', 'DESC');

    $position_ids = $position_query->execute();

    if (!$position_ids) {
      return [];
    }

    foreach ($position_storage->loadMultiple($position_ids) as $position) {
      $positions[] = $position;
    }

    return $positions;
  }

  public function getEmployeePositionByTitleAndDepartment(int $pid, string $title, int $department): array {
    $position_storage = $this->entityTypeManager->getStorage('ilr_employee_position');

    $position = $position_storage->loadByProperties([
      'persona' => $pid,
      'title' => $title,
      'department' => $department,
    ]);

    return $position ?? [];
  }

  public function getEmployeePositionLowestWeight(int $pid): ?int {
    $position_storage = $this->entityTypeManager->getStorage('ilr_employee_position');

    $result = \Drupal::entityQueryAggregate('ilr_employee_position')
      ->condition('persona', $pid)
      ->aggregate('weight', 'MIN')
      ->accessCheck(TRUE)
      ->execute();

    return $result[0]['weight_min'] ?? NULL;
  }

}
