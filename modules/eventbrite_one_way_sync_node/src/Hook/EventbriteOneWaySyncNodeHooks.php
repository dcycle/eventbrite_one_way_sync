<?php

namespace Drupal\eventbrite_one_way_sync_node\Hook;

use Drupal\Core\Entity\EntityInterface;
use Drupal\eventbrite_one_way_sync_node\EventbriteOneWaySyncNodeInterface;
use Drupal\Core\Hook\Attribute\Hook;

/**
 * Hook implementations for eventbrite_one_way_sync_node.
 */
class EventbriteOneWaySyncNodeHooks {

  /**
   * Implements hook_entity_presave().
   */
  #[Hook('entity_presave')]
  public function entityPresave(\Drupal\Core\Entity\EntityInterface $entity) {
    \Drupal::service('eventbrite_one_way_sync_node.field_mapper')->hookEntityPresave($entity);
  }

}
