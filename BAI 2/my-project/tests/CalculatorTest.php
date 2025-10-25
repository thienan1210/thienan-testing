<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Calculator.php';

class CalculatorTest extends TestCase {

    public function testAdd() {
        $calc = new Calculator();
        $this->assertEquals(4, $calc->add(2, 2));
        $this->assertEquals(4, $calc->add(2, 2));
        $this->assertEquals(0, $calc->add(2, "a"));
        $this->assertEquals(5, $calc->add(10, -5));

        // Thêm 6 test case mới
        $this->assertEquals(0, $calc->add(null, 5)); // null input
        $this->assertEquals(0, $calc->add([], 5)); // array input
        $this->assertEquals("1000000000000000000000000", $calc->add("999999999999999999999999", "1")); // số lớn
        $this->assertEquals(-1, $calc->add(-1, 0)); // số âm và 0
        $this->assertEquals(0, $calc->add("abc", "def")); // cả hai đều không phải số
        $this->assertEquals(5.5, $calc->add(2.2, 3.3)); // số thực
    }

    public function testSubtract() {
        $calc = new Calculator();
        $this->assertEquals(0, $calc->subtract(2, 2));
        $this->assertEquals(-3, $calc->subtract(2, 5));
        $this->assertEquals(15, $calc->subtract(10, -5));


        $this->assertEquals(0, $calc->subtract(null, 5));
        $this->assertEquals(0, $calc->subtract([], 5)); 
        $this->assertEquals(0, $calc->subtract("abc", 1)); 
        $this->assertEquals(0, $calc->subtract(1, "xyz")); 
        $this->assertEquals(0, $calc->subtract("abc", "xyz")); 
        $this->assertEquals(999999999999999999999998, $calc->subtract(999999999999999999999999, 1)); 
        $this->assertEquals(0, $calc->subtract(true, false));
    }

    public function testMultiply() {
        $calc = new Calculator();
        $this->assertEquals(6, $calc->multiply(2, 3));
        $this->assertEquals(0, $calc->multiply(0, 100)); 
        $this->assertEquals(-15, $calc->multiply(-3, 5));
        $this->assertEquals(0, $calc->multiply(2, "a"));
        $this->assertEquals(0, $calc->multiply(null, 5));
        $this->assertEquals(0, $calc->multiply([], 5));
        $this->assertEquals("1000000000000000000000000000", $calc->multiply("1000000000000000", "1000000000000"));
        $this->assertEquals(0, $calc->multiply("abc", "def"));
        $this->assertEquals(7.26, $calc->multiply(2.2, 3.3));
        $this->assertEquals(0, $calc->multiply(true, false));
    }

    public function testDivide() {
        $calc = new Calculator();
        $this->assertEquals(2, $calc->divide(6, 3));
        $this->assertEquals(2.4347826086956521739130434782609, $calc->divide(5.6, 2.3));
        $this->assertEquals(0, $calc->divide(0, 3));
        $this->assertEquals(0, $calc->divide(8, 0));
        $this->assertEquals(0, $calc->divide(null, 6));
        $this->assertEquals(-0.5, $calc->divide(-3, 6));
        $this->assertEquals(0, $calc->divide("abc", "def"));
        $this->assertEquals(0, $calc->divide(true, false));
        $this->assertEquals(0, $calc->divide([], []));
        $this->assertEquals(0.25804344275681855299689694594153, $calc->divide(-1.58, -6.123));
    }

    public function testSqrt() {
        $calc = new Calculator();
        $this->assertEquals(3, $calc->sqrt(9));
        $this->assertEquals(0, $calc->sqrt(0));
        $this->assertEquals(1, $calc->sqrt(1));

        $this->assertEquals(2, $calc->sqrt(4)); // căn bậc 2 số nguyên
        $this->assertEquals(0, $calc->sqrt(-9)); // số âm
        $this->assertEquals(0, $calc->sqrt("abc")); // chuỗi không phải số
        $this->assertEquals(0, $calc->sqrt(null)); // null
        $this->assertEquals(0, $calc->sqrt([])); // array
        $this->assertEquals(1.4142135623731, round($calc->sqrt(2), 13)); // số thực
        $this->assertEquals("1000000000000", $calc->sqrt("1000000000000000000000000")); // số lớn (nếu bcmath hỗ trợ)
    }

    public function testAbs() {
        $calc = new Calculator();
        $this->assertEquals(5, $calc->abs(5)); // số dương
        $this->assertEquals(5, $calc->abs(-5)); // số âm
        $this->assertEquals(0, $calc->abs(0)); // số 0
        $this->assertEquals(3.3, $calc->abs(-3.3)); // số thực âm
        $this->assertEquals(3.3, $calc->abs(3.3)); // số thực dương
        $this->assertEquals(0, $calc->abs("abc")); // chuỗi không phải số
        $this->assertEquals(0, $calc->abs(null)); // null
        $this->assertEquals(0, $calc->abs([])); // array
        $this->assertEquals("1000000000000000000000000", $calc->abs("-1000000000000000000000000")); // số lớn âm
        $this->assertEquals("1000000000000000000000000", $calc->abs("1000000000000000000000000")); // số lớn dương
    }
}