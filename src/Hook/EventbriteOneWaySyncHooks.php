<?php

namespace Drupal\eventbrite_one_way_sync\Hook;

use Drupal\eventbrite_one_way_sync\EventbriteOneWaySync;
use Drupal\Core\Hook\Attribute\Hook;

/**
 * Hook implementations for eventbrite_one_way_sync.
 */
class EventbriteOneWaySyncHooks {

  /**
   * Implements hook_cron().
   */
  #[Hook('cron')]
  public function cron() {
    eventbrite_one_way_sync()->hookCron();
  }

}
