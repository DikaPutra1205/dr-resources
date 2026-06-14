<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Livewire\Calculator;
use App\Models\TransactionContribution;

class CalculatorMathTest extends TestCase
{
    /**
     * Test shorthand parsing.
     */
    public function test_shorthand_parsing(): void
    {
        $this->assertEquals(200000000, Calculator::parseShorthand('200m'));
        $this->assertEquals(200000000, Calculator::parseShorthand('200M'));
        $this->assertEquals(2500000, Calculator::parseShorthand('2.5m'));
        $this->assertEquals(2500000, Calculator::parseShorthand('2,5m'));
        $this->assertEquals(150000, Calculator::parseShorthand('150k'));
        $this->assertEquals(150000, Calculator::parseShorthand('150K'));
        $this->assertEquals(200000000, Calculator::parseShorthand('200.000.000'));
        $this->assertEquals(0, Calculator::parseShorthand(''));
        $this->assertEquals(100, Calculator::parseShorthand('100'));
    }

    /**
     * Test trip breakdown calculation with Gross = Net * (1 + TaxRate) formula.
     */
    public function test_trip_breakdown_math(): void
    {
        $capacity = 10000000; // 10M Net capacity
        $taxRate = 0.08;      // 8% tax

        // If we send 21.6M Gross, it is exactly 2 trips of 10M Net each (20M Net total)
        // 20M Net * 1.08 = 21.6M Gross
        $foodSent = 21600000;
        
        $breakdown = TransactionContribution::calculateTripBreakdown(
            $capacity,
            $taxRate,
            $foodSent,
            0,
            0,
            0
        );

        $this->assertCount(2, $breakdown);
        
        // Trip 1 details
        $this->assertEquals(1, $breakdown[0]['trip']);
        $this->assertEquals(10800000, $breakdown[0]['resources']['food']['sent']); // 10.8M Gross
        $this->assertEquals(10000000, $breakdown[0]['resources']['food']['received']); // 10M Net

        // Trip 2 details
        $this->assertEquals(2, $breakdown[1]['trip']);
        $this->assertEquals(10800000, $breakdown[1]['resources']['food']['sent']); // 10.8M Gross
        $this->assertEquals(10000000, $breakdown[1]['resources']['food']['received']); // 10M Net
    }
}
