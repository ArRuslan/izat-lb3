<?php declare(strict_types=1);

namespace tests;

use BcMath\Number;
use PHPUnit\Framework\TestCase;
use src\Calculator;
use src\CalculatorException;

final class CalculatorTest extends TestCase {
    public function testAddOperation(): void {
        $actual = new Calculator()->add("4", "2");
        $this->assertSame("6", $actual);
    }

    public function testSubOperation(): void {
        $actual = new Calculator()->subtract("4", "2");
        $this->assertSame("2", $actual);
    }

    public function testMulOperation(): void {
        $actual = new Calculator()->multiply("4", "2");
        $this->assertSame("8", $actual);
    }

    public function testDivOperation(): void {
        $actual = new Calculator()->divide("4", "2");
        $this->assertSame("2", $actual);
    }

    public function testDivFloatOperation(): void {
        $actual = new Calculator()->divide("1", "2");
        $this->assertSame("0.500", $actual);
    }

    public function testDivZeroOperation(): void {
        $this->expectException(CalculatorException::class);
        new Calculator()->divide("4", "0");
    }

    public function testInvalidNumberA(): void {
        $this->expectException(CalculatorException::class);
        new Calculator()->add("a", "2");
    }

    public function testInvalidNumberB(): void {
        $this->expectException(CalculatorException::class);
        new Calculator()->add("4", "b");
    }
}