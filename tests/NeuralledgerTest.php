<?php
/**
 * Tests for NeuralLedger
 */

use PHPUnit\Framework\TestCase;
use Neuralledger\Neuralledger;

class NeuralledgerTest extends TestCase {
    private Neuralledger $instance;

    protected function setUp(): void {
        $this->instance = new Neuralledger(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Neuralledger::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
