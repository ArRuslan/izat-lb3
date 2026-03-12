<?php

namespace src;

use BcMath\Number;
use ErrorException;

final class CalculatorException extends ErrorException {
}

final class Calculator {
    private function parseNum(string $num): Number {
        try{
            return new Number($num);
        } catch(\ValueError) {
            throw new CalculatorException("Invalid number: " . $num);
        }
    }

    private function formatNum(Number $num): string {
        if($num->mod(1)->compare(0) != 0) {
            $int_len = strpos($num->value, ".");
            $sub = substr($num->value, 0, $int_len + 4);
            return str_pad($sub, $int_len + 4, "0", STR_PAD_RIGHT);
        }
        return $num->value;
    }

    public function add(string $a, string $b): string {
        $num_a = $this->parseNum($a);
        $num_b = $this->parseNum($b);
        $result = $num_a->add($num_b);
        return $this->formatNum($result);
    }

    public function subtract(string $a, string $b): string {
        $num_a = $this->parseNum($a);
        $num_b = $this->parseNum($b);
        $result = $num_a->sub($num_b);
        return $this->formatNum($result);
    }

    public function multiply(string $a, string $b): string {
        $num_a = $this->parseNum($a);
        $num_b = $this->parseNum($b);
        $result = $num_a->mul($num_b);
        return $this->formatNum($result);
    }

    public function divide(string $a, string $b): string {
        $num_a = $this->parseNum($a);
        $num_b = $this->parseNum($b);

        if ($num_b->compare(0) == 0) {
            throw new CalculatorException("Can't divide by zero!");
        }

        $result = $num_a->div($num_b);
        return $this->formatNum($result);
    }

    public function calculate(string $a, string $b, string $op): string {
        switch($op) {
            case "add": return $this->add($a, $b);
            case "sub": return $this->subtract($a, $b);
            case "mul": return $this->multiply($a, $b);
            case "div": return $this->divide($a, $b);
            default: throw new CalculatorException("Invalid operation!");
        }
    }
}