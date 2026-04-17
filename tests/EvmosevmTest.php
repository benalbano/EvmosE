<?php
/**
 * Tests for EvmosEVM
 */

use PHPUnit\Framework\TestCase;
use Evmosevm\Evmosevm;

class EvmosevmTest extends TestCase {
    private Evmosevm $instance;

    protected function setUp(): void {
        $this->instance = new Evmosevm(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Evmosevm::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
