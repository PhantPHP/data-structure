<?php

declare(strict_types=1);

namespace Test\Abstract\Value;

use Test\Abstract\Fixture\Value\Integer;
use Phant\Error\NotCompliant;
use Phant\DataStructure\Range\Integer as Range;

final class IntegerTest extends \PHPUnit\Framework\TestCase
{
    public function testInterface(): void
    {
        $integer = new Integer(123);

        $this->assertIsInt($integer->value);
        $this->assertEquals(123, $integer->value);
    }


    public function testWithinMinAndMax(): void
    {
        $integer = new Integer(5);

        $this->assertEquals(5, $integer->value);
    }

    public function testEqualToMinAndMax(): void
    {
        $this->assertEquals(-127, (new Integer(-127))->value);
        $this->assertEquals(127, (new Integer(127))->value);
    }

    public function testBelowMin(): void
    {
        $this->expectException(NotCompliant::class);
        $this->expectExceptionMessage('Min value : -127');

        new Integer(-128);
    }

    public function testAboveMax(): void
    {
        $this->expectException(NotCompliant::class);
        $this->expectExceptionMessage('Max value : 127');

        new Integer(128);
    }
}
