<?php

declare(strict_types=1);

namespace Test\Range;

use Phant\DataStructure\Range\Date as Range;
use Phant\DataStructure\Time\Date;
use Phant\DataStructure\Time\DateTime;
use Phant\Error\NotCompliant;

final class DateTest extends \PHPUnit\Framework\TestCase
{
    public function testBoundsAreDates(): void
    {
        $range = new Range('2000-01-01', '2010-01-01');

        $this->assertInstanceOf(Date::class, $range->min);
        $this->assertInstanceOf(Date::class, $range->max);
        $this->assertEquals('2000-01-01', (string)$range->min);
        $this->assertEquals('2010-01-01', (string)$range->max);
    }

    public function testDateTimeBoundIsTruncated(): void
    {
        $range = new Range(new DateTime('2020-01-01 15:00:00'));

        $this->assertInstanceOf(Date::class, $range->min);
        $this->assertEquals('2020-01-01', (string)$range->min);
    }

    public function testMinAboveMax(): void
    {
        $this->expectException(NotCompliant::class);
        $this->expectExceptionMessage('min must be below or equal to max');

        new Range('2010-01-01', '2000-01-01');
    }

    public function testDateTimeBoundKeepsCalendarDayOfItsTimezone(): void
    {
        $range = new Range(new DateTime('2020-01-01 23:00:00', timezone: new \DateTimeZone('America/New_York')));

        $this->assertEquals('2020-01-01', (string)$range->min);
    }

    public function testFromTimestamp(): void
    {
        $range = new Range(0);

        $this->assertEquals('1970-01-01', (string)$range->min);
    }
}
