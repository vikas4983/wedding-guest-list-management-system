<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

use function PHPUnit\Framework\assertEquals;
use function PHPUnit\Framework\assertTrue;

class CalculationTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_calculation()
    {
        $a = 10;
        $b = 10;
        $result = $a + $b;
        return assertTrue($result === 20);
    }
}
