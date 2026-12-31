<?php

declare(strict_types=1);

namespace Test\Range;

use Phant\DataStructure\Range\DateTime as Range;
use Phant\DataStructure\Time\DateTime;
use Phant\Error\NotCompliant;

final class DateTimeTest extends \PHPUnit\Framework\TestCase
{
    public function testMinAndMax(): void
    {
        $range = new Range('2000-01-01', '2010-01-01');

        $this->assertInstanceOf(DateTime::class, $range->min);
        $this->assertInstanceOf(DateTime::class, $range->max);
        $this->assertEquals('2000-01-01 00:00:00', (string)$range->min);
        $this->assertEquals('2010-01-01 00:00:00', (string)$range->max);
    }

    public function testOnlyMin(): void
    {
        $range = new Range('2000-01-01');

        $this->assertEquals('2000-01-01 00:00:00', (string)$range->min);
        $this->assertNull($range->max);
    }

    public function testOnlyMax(): void
    {
        $range = new Range(null, '2010-01-01');

        $this->assertNull($range->min);
        $this->assertEquals('2010-01-01 00:00:00', (string)$range->max);
    }

    public function testFromTimestamp(): void
    {
        $range = new Range(0);

        $this->assertEquals(0, $range->min->time);
    }

    public function testFromObject(): void
    {
        $min = new DateTime('2000-01-01');
        $range = new Range($min);

        $this->assertEquals($min, $range->min);
    }

    public function testNoBound(): void
    {
        $this->expectException(NotCompliant::class);
        $this->expectExceptionMessage('min or max must be defined');

        new Range();
    }

    public function testMinAboveMax(): void
    {
        $this->expectException(NotCompliant::class);
        $this->expectExceptionMessage('min must be below or equal to max');

        new Range('2010-01-01', '2000-01-01');
    }

    public function testMinEqualsMax(): void
    {
        $range = new Range('2000-01-01', '2000-01-01');

        $this->assertEquals($range->min, $range->max);
    }
}
