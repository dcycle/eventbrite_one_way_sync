<?php

namespace Drupal\Tests\eventbrite_one_way_sync_node\Unit;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\eventbrite_one_way_sync_node\EventbriteOneWaySyncNode;

/**
 * Test EventbriteOneWaySyncNode.
 *
 * @group eventbrite_one_way_sync
 */
#[Group('eventbrite_one_way_sync')]
class EventbriteOneWaySyncNodeTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = $this->getMockBuilder(EventbriteOneWaySyncNode::class)
      // NULL = no methods are mocked; otherwise list the methods here.
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    $this->assertTrue(is_object($object));
  }

}
