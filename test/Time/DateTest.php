<?php

declare(strict_types=1);

namespace Test\Time;

use Phant\DataStructure\Range\Date as Range;
use Phant\DataStructure\Time\Date;
use Test\Time\Fixture\BoundedDate;
use Phant\Error\NotCompliant;

final class DateTest extends \PHPUnit\Framework\TestCase
{
    protected Date $fixture;

    public function setUp(): void
    {
        $this->fixture = new Date('1954-06-07');
    }

    public function testInterface(): void
    {
        $this->assertEquals('1954-06-07', (string)$this->fixture);

        $this->assertIsString($this->fixture->date);
        $this->assertEquals('1954-06-07', $this->fixture->date);

        $this->assertIsInt($this->fixture->time);
        $this->assertEquals(-491356800, $this->fixture->time);

        $this->assertInstanceOf(\DateTimeImmutable::class, $this->fixture);
    }

    public function testBuild(): void
    {
        $date = new Date('now');

        $this->assertIsObject($date);

        $expectedDate = (new \DateTimeImmutable('2028-12-31'))->getTimestamp();

        $dates = [
            [$expectedDate, $expectedDate],
            ['2028-12-31', $expectedDate],
            ['2028-12-31 13:14:15', $expectedDate],
            ['2028/12/31', $expectedDate],
            ['31-12-2028', $expectedDate],
            ['31.12.2028', $expectedDate],
            ['2028/12/31 13:14:15', $expectedDate],
            ['31-12-2028', $expectedDate],
            ['31 Dec 2028', $expectedDate],
            ['31 December 2028', $expectedDate],
            [' December 31, 2028 ', $expectedDate],
            ['2028/12/31 13:14', $expectedDate],
        ];

        foreach ($dates as [$dateString, $expectedTime]) {
            $parsedDateTime = new Date($dateString);
            $this->assertSame($expectedTime, $parsedDateTime->time, (string) $dateString);
        }
    }

    public function testBuildFromTime(): void
    {
        $date = new Date(-491356800);

        $this->assertIsObject($date);

        $this->assertIsString($date->date);
        $this->assertEquals('1954-06-07', $date->date);
    }

    public function testNotCompliant(): void
    {
        $this->expectException(NotCompliant::class);

        new Date('wingardium leviosa');
    }

    public function testIsBefore(): void
    {
        // Before
        $result = $this->fixture->isBefore('1954-06-08');
        $this->assertIsBool($result);
        $this->assertEquals(true, $result);

        // Current
        $result = $this->fixture->isBefore('1954-06-07');
        $this->assertIsBool($result);
        $this->assertEquals(false, $result);

        // After
        $result = $this->fixture->isBefore('1954-06-06');
        $this->assertIsBool($result);
        $this->assertEquals(false, $result);
    }

    public function testIsCurrent(): void
    {
        // Before
        $result = $this->fixture->isCurrent('1954-06-08');
        $this->assertIsBool($result);
        $this->assertEquals(false, $result);

        // Current
        $result = $this->fixture->isCurrent('1954-06-07');
        $this->assertIsBool($result);
        $this->assertEquals(true, $result);

        // Current
        $result = $this->fixture->isCurrent('1954-06-07 10:00:00');
        $this->assertIsBool($result);
        $this->assertEquals(true, $result);

        // After
        $result = $this->fixture->isCurrent('1954-06-06');
        $this->assertIsBool($result);
        $this->assertEquals(false, $result);
    }

    public function testIsAfter(): void
    {
        // Before
        $result = $this->fixture->isAfter('1954-06-08');
        $this->assertIsBool($result);
        $this->assertEquals(false, $result);

        // Current
        $result = $this->fixture->isAfter('1954-06-07');
        $this->assertIsBool($result);
        $this->assertEquals(false, $result);

        // After
        $result = $this->fixture->isAfter('1954-06-06');
        $this->assertIsBool($result);
        $this->assertEquals(true, $result);
    }

    public function testIsBeforeNotStrict(): void
    {
        // Before
        $result = $this->fixture->isBefore('1954-06-08', strict: false);
        $this->assertIsBool($result);
        $this->assertEquals(true, $result);

        // Current
        $result = $this->fixture->isBefore('1954-06-07', strict: false);
        $this->assertIsBool($result);
        $this->assertEquals(true, $result);

        // Current
        $result = $this->fixture->isBefore('1954-06-07 10:00:00', strict: false);
        $this->assertIsBool($result);
        $this->assertEquals(true, $result);

        // After
        $result = $this->fixture->isBefore('1954-06-06', strict: false);
        $this->assertIsBool($result);
        $this->assertEquals(false, $result);
    }

    public function testIsAfterNotStrict(): void
    {
        // Before
        $result = $this->fixture->isAfter('1954-06-08', strict: false);
        $this->assertIsBool($result);
        $this->assertEquals(false, $result);

        // Current
        $result = $this->fixture->isAfter('1954-06-07', strict: false);
        $this->assertIsBool($result);
        $this->assertEquals(true, $result);

        // Current
        $result = $this->fixture->isAfter('1954-06-07 10:00:00', strict: false);
        $this->assertIsBool($result);
        $this->assertEquals(true, $result);

        // After
        $result = $this->fixture->isAfter('1954-06-06', strict: false);
        $this->assertIsBool($result);
        $this->assertEquals(true, $result);
    }

    public function testBelowMin(): void
    {
        $this->expectException(NotCompliant::class);
        $this->expectExceptionMessage('Min value : 1900-01-01');

        new Date('1899-12-31', range: new Range('1900-01-01'));
    }

    public function testAboveMax(): void
    {
        $this->expectException(NotCompliant::class);
        $this->expectExceptionMessage('Max value : 2000-12-31');

        new Date('2001-01-01', range: new Range(null, '2000-12-31'));
    }

    public function testTimeIgnoredOnBounds(): void
    {
        $date = new Date('2000-12-31 23:00:00', range: new Range(null, '2000-12-31'));

        $this->assertEquals('2000-12-31', (string)$date);
    }

    public function testNowWithinNowRange(): void
    {
        $date = new Date('now', range: new Range(null, 'now'));

        $this->assertInstanceOf(Date::class, $date);
    }

    public function testBoundedSubclassCompareOutOfRange(): void
    {
        $date = new BoundedDate('1950-01-01');

        $this->assertTrue($date->isAfter('1800-01-01'));
        $this->assertTrue($date->isBefore('2050-01-01'));
        $this->assertFalse($date->isCurrent('1800-01-01'));
    }

    public function testBoundedSubclassOutOfRange(): void
    {
        $this->expectException(NotCompliant::class);
        $this->expectExceptionMessage('Min value : 1900-01-01');

        new BoundedDate('1899-12-31');
    }

    public function testOtherTimezoneOnMaxBound(): void
    {
        $date = new Date('2000-12-31', timezone: new \DateTimeZone('America/New_York'), range: new Range(null, '2000-12-31'));

        $this->assertEquals('2000-12-31', (string)$date);
    }

    public function testOtherTimezoneOnMinBound(): void
    {
        $date = new Date('1900-01-01', timezone: new \DateTimeZone('Asia/Tokyo'), range: new Range('1900-01-01'));

        $this->assertEquals('1900-01-01', (string)$date);
    }
}
