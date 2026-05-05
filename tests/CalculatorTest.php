// tests/CalculatorTest.php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Calculator.php';

class CalculatorTest extends TestCase
{
    protected Calculator $calc;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calc = new Calculator();
    }

    public function testAddition()
    {
        $result = $this->calc->add(2, 3);
        $this->assertEquals(5, $result);
    }

    public function testSubtraction()
    {
        $this->assertEquals(1, $this->calc->subtract(3, 2));
    }

    public function testMultiplication()
    {
        $this->assertEquals(6, $this->calc->multiply(2, 3));
    }

    public function testDivision()
    {
        $this->assertEquals(2, $this->calc->divide(6, 3));
    }

    public function testDivisionByZero()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->calc->divide(5, 0);
    }
}