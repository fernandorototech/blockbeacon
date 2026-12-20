<?php
/**
 * Tests for blockbeacon
 */

use PHPUnit\Framework\TestCase;
use Blockbeacon\Blockbeacon;

class BlockbeaconTest extends TestCase {
    private Blockbeacon $instance;

    protected function setUp(): void {
        $this->instance = new Blockbeacon(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Blockbeacon::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
