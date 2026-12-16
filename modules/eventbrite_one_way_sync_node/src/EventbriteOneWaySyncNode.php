<?php

namespace Drupal\eventbrite_one_way_sync_node;

use Drupal\Core\Entity\EntityInterface;
use Drupal\eventbrite_one_way_sync\EventbriteEvent\EventbriteEventValidInterface;
use Drupal\eventbrite_one_way_sync_node\FieldMapper\FieldMapper;
use Drupal\eventbrite_one_way_sync_node\Utilities\DependencyInjection;


/**
 * EventbriteOneWaySyncNode singleton.
 *
 * Use \Drupal::service('eventbrite_one_way_sync_node').
 */
class EventbriteOneWaySyncNode implements EventbriteOneWaySyncNodeInterface {

  use DependencyInjection;

  /**
   * Constructs the EventbriteOneWaySyncNode service.
   *
   * @param \Drupal\eventbrite_one_way_sync_node\FieldMapper\FieldMapper $fieldMapper
   *   The field mapper service.
   */
  public function __construct(
    protected FieldMapper $fieldMapper,
  ) {}

  /**
   * {@inheritdoc}
   */
  public function process(EventbriteEventValidInterface $event) {
    $this->nodeFactory()
      ->getOrCreateNode($event)
      ->syncWithEventbriteEvent()
      ->save();

    $event->removeFromQueue();
  }

  /**
   * Testable implementation of hook_presave().
   */
  public function hookPresave(EntityInterface $entity) {
    $this->fieldMapper->hookEntityPresave($entity);
  }

}
