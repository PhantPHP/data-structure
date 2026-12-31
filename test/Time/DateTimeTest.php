<?php

declare(strict_types=1);

namespace Test\Time;

use Phant\DataStructure\Range\DateTime as Range;
use Phant\DataStructure\Time\DateTime;
use Phant\Error\NotCompliant;

final class DateTimeTest extends \PHPUnit\Framework\TestCase
{
    protected DateTime $fixture;

    public function setUp(): void
    {
        $this->fixture = new DateTime('1954-06-07 12:34:56', 'Y-m-d H:i:s');
    }

    public function testInterface(): void
    {
        $this->assertEquals('1954-06-07 12:34:56', (string)$this->fixture);

        $this->assertIsString($this->fixture->date);
        $this->assertEquals('1954-06-07 12:34:56', $this->fixture->date);

        $this->assertIsInt($this->fixture->time);
        $this->assertEquals(-491311504, $this->fixture->time);

        $this->assertIsString($this->fixture->getUtc());
        $this->assertEquals('1954-06-07T12:34:56Z', $this->fixture->getUtc());

        $this->assertInstanceOf(\DateTimeImmutable::class, $this->fixture);
    }

    public function testBuild(): void
    {
        $dateTime = new DateTime('now');

        $this->assertIsObject($dateTime);

        $expectedDate = (new \DateTimeImmutable('2028-12-31'))->getTimestamp();
        $expectedDateTime = (new \DateTimeImmutable('2028-12-31 13:14:15'))->getTimestamp();
        $expectedOffsetDateTime = (new \DateTimeImmutable('2028-12-31T13:14:15+02:00'))->getTimestamp();

        $dateTimes = [
            [$expectedDate, $expectedDate],
            ['2028-12-31', $expectedDate],
            ['2028-12-31 13:14:15', $expectedDateTime],
            ['2028-12-31T13:14:15+02:00', $expectedOffsetDateTime],
            ['2028/12/31', $expectedDate],
            ['31-12-2028', $expectedDate],
            ['31.12.2028', $expectedDate],
            ['2028/12/31 13:14:15', $expectedDateTime],
            ['31-12-2028', $expectedDate],
            ['31 Dec 2028', $expectedDate],
            ['31 December 2028', $expectedDate],
            [' December 31, 2028 ', $expectedDate],
            ['2028/12/31 13:14', (new \DateTimeImmutable('2028-12-31 13:14:00'))->getTimestamp()],
        ];

        foreach ($dateTimes as [$dateString, $expectedTime]) {
            $parsedDateTime = new DateTime($dateString);
            $this->assertSame($expectedTime, $parsedDateTime->time, (string) $dateString);
        }
    }

    public function testBuildFromTime(): void
    {
        $dateTime = new DateTime(-491311504);

        $this->assertIsObject($dateTime);

        $this->assertIsString($dateTime->date);
        $this->assertEquals('1954-06-07 12:34:56', $dateTime->date);
    }

    public function testNotCompliant(): void
    {
        $this->expectException(NotCompliant::class);

        new DateTime('wingardium leviosa');
    }

    public function testIsBefore(): void
    {
        // Before
        $result = $this->fixture->isBefore('1954-06-07 12:34:57');
        $this->assertIsBool($result);
        $this->assertEquals(true, $result);

        // Current
        $result = $this->fixture->isBefore('1954-06-07 12:34:56');
        $this->assertIsBool($result);
        $this->assertEquals(false, $result);

        // After
        $result = $this->fixture->isBefore('1954-06-07 12:34:55');
        $this->assertIsBool($result);
        $this->assertEquals(false, $result);
    }

    public function testIsCurrent(): void
    {
        // Before
        $result = $this->fixture->isCurrent('1954-06-07 12:34:57');
        $this->assertIsBool($result);
        $this->assertEquals(false, $result);

        // Current
        $result = $this->fixture->isCurrent('1954-06-07 12:34:56');
        $this->assertIsBool($result);
        $this->assertEquals(true, $result);

        // After
        $result = $this->fixture->isCurrent('1954-06-07 12:34:55');
        $this->assertIsBool($result);
        $this->assertEquals(false, $result);
    }

    public function testIsAfter(): void
    {
        // Before
        $result = $this->fixture->isAfter('1954-06-07 12:34:56');
        $this->assertIsBool($result);
        $this->assertEquals(false, $result);

        // Current
        $result = $this->fixture->isAfter('1954-06-07 12:34:56');
        $this->assertIsBool($result);
        $this->assertEquals(false, $result);

        // After
        $result = $this->fixture->isAfter('1954-06-07 12:34:55');
        $this->assertIsBool($result);
        $this->assertEquals(true, $result);
    }

    public function testIsBeforeNotStrict(): void
    {
        // Before
        $result = $this->fixture->isBefore('1954-06-07 12:34:57', strict: false);
        $this->assertIsBool($result);
        $this->assertEquals(true, $result);

        // Current
        $result = $this->fixture->isBefore('1954-06-07 12:34:56', strict: false);
        $this->assertIsBool($result);
        $this->assertEquals(true, $result);

        // After
        $result = $this->fixture->isBefore('1954-06-07 12:34:55', strict: false);
        $this->assertIsBool($result);
        $this->assertEquals(false, $result);
    }

    public function testIsAfterNotStrict(): void
    {
        // Before
        $result = $this->fixture->isAfter('1954-06-07 12:34:57', strict: false);
        $this->assertIsBool($result);
        $this->assertEquals(false, $result);

        // Current
        $result = $this->fixture->isAfter('1954-06-07 12:34:56', strict: false);
        $this->assertIsBool($result);
        $this->assertEquals(true, $result);

        // After
        $result = $this->fixture->isAfter('1954-06-07 12:34:55', strict: false);
        $this->assertIsBool($result);
        $this->assertEquals(true, $result);
    }

    public function testWithinRange(): void
    {
        $range = new Range('2000-01-01', '2010-01-01');
        $dateTime = new DateTime('2005-06-01 12:00:00', range: $range);

        $this->assertSame($range, $dateTime->range);
    }

    public function testEqualToBounds(): void
    {
        $range = new Range('2000-01-01', '2010-01-01');

        $this->assertEquals('2000-01-01 00:00:00', (string)new DateTime('2000-01-01 00:00:00', range: $range));
        $this->assertEquals('2010-01-01 00:00:00', (string)new DateTime('2010-01-01 00:00:00', range: $range));
    }

    public function testBelowMin(): void
    {
        $this->expectException(NotCompliant::class);
        $this->expectExceptionMessage('Min value : 2000-01-01 00:00:00');

        new DateTime('1999-12-31 23:59:59', range: new Range('2000-01-01', '2010-01-01'));
    }

    public function testAboveMax(): void
    {
        $this->expectException(NotCompliant::class);
        $this->expectExceptionMessage('Max value : 2010-01-01 00:00:00');

        new DateTime('2010-01-01 00:00:01', range: new Range('2000-01-01', '2010-01-01'));
    }

    public function testWithoutRange(): void
    {
        $this->assertNull((new DateTime('2000-01-01'))->range);
    }

    public function testMicrosecondsIgnoredOnBounds(): void
    {
        $dateTime = new DateTime('2010-01-01 00:00:00.5', range: new Range(null, '2010-01-01'));

        $this->assertEquals('2010-01-01 00:00:00', (string)$dateTime);
    }

    public function testDateRangeAllowsWholeDay(): void
    {
        $range = new \Phant\DataStructure\Range\Date(null, '2000-12-31');
        $dateTime = new DateTime('2000-12-31 12:00:00', range: $range);

        $this->assertEquals('2000-12-31 12:00:00', (string)$dateTime);
    }
}
