<?php

declare(strict_types=1);

namespace Test\Abstract\Value;

use Test\Abstract\Fixture\Value\Decimal;
use Phant\Error\NotCompliant;
use Phant\DataStructure\Range\Decimal as Range;

final class DecimalTest extends \PHPUnit\Framework\TestCase
{
    public function testInterface(): void
    {
        $decimal = new Decimal(123.5678);

        $this->assertIsFloat($decimal->value);
        $this->assertEquals(123.5678, $decimal->value);
    }

    public function testWithinMinAndMax(): void
    {
        $decimal = new Decimal(5.5);

        $this->assertEquals(5.5, $decimal->value);
    }

    public function testEqualToMinAndMax(): void
    {
        $this->assertEquals(-127.0, (new Decimal(-127.0))->value);
        $this->assertEquals(127, (new Decimal(127.0))->value);
    }

    public function testBelowMin(): void
    {
        $this->expectException(NotCompliant::class);
        $this->expectExceptionMessage('Min value : -127');

        new Decimal(-127.01);
    }

    public function testAboveMax(): void
    {
        $this->expectException(NotCompliant::class);
        $this->expectExceptionMessage('Max value : 127');

        new Decimal(127.01);
    }
}
