<?php
use PHPUnit\Framework\TestCase;

final class LineageValidatorTest extends TestCase
{
    public function testComputeChildGeneration()
    {
        require_once __DIR__ . '/../application/libraries/LineageValidator.php';
        $this->assertSame(5, LineageValidator::compute_child_generation(4));
        $this->assertNull(LineageValidator::compute_child_generation(null));
    }

    public function testValidateChildGeneration()
    {
        require_once __DIR__ . '/../application/libraries/LineageValidator.php';
        $this->assertTrue(LineageValidator::validate_child_generation(3, 4));
        $this->assertFalse(LineageValidator::validate_child_generation(3, 5));
        $this->assertTrue(LineageValidator::validate_child_generation(null, 2));
        $this->assertTrue(LineageValidator::validate_child_generation(2, null));
    }
}
