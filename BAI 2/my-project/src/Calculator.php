<?php

class Calculator
{
    public function add($a, $b) 
    {
        if (!is_numeric($a) || !is_numeric($b)) {
            return 0;
        }
        // Use bcadd for large numbers
        if (is_string($a) || is_string($b) || $a > PHP_INT_MAX || $b > PHP_INT_MAX) {
            return bcadd($a, $b);
        }
        return $a + $b;
    }

    public function subtract($a, $b)
    {
        if (!is_numeric($a) || !is_numeric($b)) {
            return 0;
        }

        // Nếu cả hai là chuỗi số hợp lệ hoặc vượt quá PHP_INT_MAX thì dùng bcsub
        $isBigA = (is_string($a) && preg_match('/^-?\d+(\.\d+)?$/', $a)) || $a > PHP_INT_MAX;
        $isBigB = (is_string($b) && preg_match('/^-?\d+(\.\d+)?$/', $b)) || $b > PHP_INT_MAX;

        if ($isBigA && $isBigB) {
            return bcsub($a, $b);
        }

        return $a - $b;
    }

    public function multiply($a, $b)
    {
        if (!is_numeric($a) || !is_numeric($b)) {
            return 0;
        }

        // Nếu là số lớn hoặc chuỗi số hợp lệ thì dùng bcmul
        $isBigA = (is_string($a) && preg_match('/^-?\d+(\.\d+)?$/', $a)) || $a > PHP_INT_MAX;
        $isBigB = (is_string($b) && preg_match('/^-?\d+(\.\d+)?$/', $b)) || $b > PHP_INT_MAX;

        if ($isBigA && $isBigB) {
            return bcmul($a, $b);
        }

        return $a * $b;
    }

    public function divide($a, $b)
    {
        if (!is_numeric($a) || !is_numeric($b) || $b == 0) {
            return 0;
        }
        return $a / $b;
    }

    public function sqrt($a)
    {
        if (!is_numeric($a) || $a < 0) {
            return 0;
        }
        // Nếu là số lớn hoặc chuỗi số hợp lệ thì dùng bcsqrt
        $isBigA = (is_string($a) && preg_match('/^\d+(\.\d+)?$/', $a)) || $a > PHP_INT_MAX;
        if ($isBigA && function_exists('bcsqrt')) {
            return bcsqrt($a);
        }
        return sqrt($a);
    }

    public function abs($a)
    {
        if (!is_numeric($a)) {
            return 0;
        }
        // Nếu là số lớn hoặc chuỗi số hợp lệ thì dùng bccomp
        $isBigA = (is_string($a) && preg_match('/^-?\d+(\.\d+)?$/', $a)) || abs($a) > PHP_INT_MAX;
        if ($isBigA && function_exists('bccomp')) {
            return bccomp($a, '0') < 0 ? bcmul($a, '-1') : $a;
        }
        return abs($a);
    }

    
}

// run test
// $calculator = new Calculator();
// $result = $calculator->add(2, 3);
// echo "The sum is: " . $result . "\n"; // Output: The sum is: 5

// $resultTC1 = $calculator->add(a: 10, b: 20);
// echo "The sum is: " . $resultTC1 . "\n"; // Output: The sum is: 30

// $resultTC2 = $calculator->add(a: -1, b: 0);
// echo "The sum is: " . $resultTC2 . "\n"; // Output: The sum is: -1

// $resultTC3 = $calculator->add(a: 10, b: "abc");
// echo "The sum is: " . $resultTC3 . "\n"; 

// $resultTC4 = $calculator->add(a: "999999999999999999999999", b: "1");
// echo "The sum is: " . $resultTC4 . "\n"; // Output: The sum is: 1000000000000000000000000

// $calculator = new Calculator();
// $result = $calculator->subtract(99999999999999999999999, 1);
// echo "Result: " . $result . "\n";