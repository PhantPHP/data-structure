<?php

declare(strict_types=1);

namespace Test\Time;

use Phant\DataStructure\Range\Date as Range;
use Phant\DataStructure\Time\DateInterval;
use Phant\DataStructure\Time\Duration;
use Phant\Error\NotCompliant;

final class DateIntervalTest extends \PHPUnit\Framework\TestCase
{
    protected DateInterval $fixture;
    protected DateInterval $fixtureWithoutFrom;
    protected DateInterval $fixtureWithoutEnd;

    public function setUp(): void
    {
        $this->fixture = DateInterval::make(
            '1954-06-07',
            '1970-01-01'
        );
        $this->fixtureWithoutFrom = DateInterval::make(
            null,
            '1970-01-01'
        );
        $this->fixtureWithoutEnd = DateInterval::make(
            '1954-06-07',
            null
        );
    }

    public function testInterface(): void
    {
        $this->assertIsObject($this->fixture->from);
        $this->assertEquals('1954-06-07', (string)$this->fixture->from);

        $this->assertIsObject($this->fixture->to);
        $this->assertEquals('1970-01-01', (string)$this->fixture->to);

        $this->assertIsObject($this->fixture->duration);
        $this->assertInstanceOf(Duration::class, $this->fixture->duration);
        $this->assertEquals(new Duration(
            strtotime('1970-01-01 00:00:00') - strtotime('1954-06-07 00:00:00')
        ), DateInterval::make(
            '1954-06-07',
            '1970-01-01 23:59:59'
        )->duration);
    }

    public function testIsBefore(): void
    {
        // Before
        $this->assertFalse($this->fixture->isBefore('1954-06-06'));
        $this->assertFalse($this->fixtureWithoutFrom->isBefore('1954-06-06'));
        $this->assertFalse($this->fixtureWithoutEnd->isBefore('1954-06-06'));

        // During start
        $this->assertFalse($this->fixture->isBefore('1954-06-07'));
        $this->assertFalse($this->fixtureWithoutFrom->isBefore('1954-06-07'));
        $this->assertFalse($this->fixtureWithoutEnd->isBefore('1954-06-07'));

        // During
        $this->assertFalse($this->fixture->isBefore('1960-02-23'));
        $this->assertFalse($this->fixtureWithoutFrom->isBefore('1960-02-23'));
        $this->assertTrue($this->fixtureWithoutEnd->isBefore('1960-02-23'));

        // During end
        $this->assertFalse($this->fixture->isBefore('1970-01-01'));
        $this->assertFalse($this->fixtureWithoutFrom->isBefore('1970-01-01'));
        $this->assertTrue($this->fixtureWithoutEnd->isBefore('1970-01-01'));

        // After
        $this->assertTrue($this->fixture->isBefore('1970-01-03'));
        $this->assertTrue($this->fixtureWithoutFrom->isBefore('1970-01-03'));
        $this->assertTrue($this->fixtureWithoutEnd->isBefore('1970-01-03'));
    }

    public function testIsDuring(): void
    {
        // Before
        $this->assertFalse($this->fixture->isDuring('1954-06-06'));
        $this->assertTrue($this->fixtureWithoutFrom->isDuring('1954-06-06'));
        $this->assertFalse($this->fixtureWithoutEnd->isDuring('1954-06-06'));

        // During start
        $this->assertTrue($this->fixture->isDuring('1954-06-07'));
        $this->assertTrue($this->fixtureWithoutFrom->isDuring('1954-06-07'));
        $this->assertTrue($this->fixtureWithoutEnd->isDuring('1954-06-07'));

        // During
        $this->assertTrue($this->fixture->isDuring('1960-02-23'));
        $this->assertTrue($this->fixtureWithoutFrom->isDuring('1960-02-23'));
        $this->assertTrue($this->fixtureWithoutEnd->isDuring('1960-02-23'));

        // During end
        $this->assertTrue($this->fixture->isDuring('1970-01-01'));
        $this->assertTrue($this->fixtureWithoutFrom->isDuring('1970-01-01'));
        $this->assertTrue($this->fixtureWithoutEnd->isDuring('1970-01-01'));

        // After
        $this->assertFalse($this->fixture->isDuring('1970-01-03'));
        $this->assertFalse($this->fixtureWithoutFrom->isDuring('1970-01-03'));
        $this->assertTrue($this->fixtureWithoutEnd->isDuring('1970-01-03'));
    }

    public function testIsAfter(): void
    {
        // Before
        $this->assertTrue($this->fixture->isAfter('1954-06-06'));
        $this->assertTrue($this->fixtureWithoutFrom->isAfter('1954-06-06'));
        $this->assertTrue($this->fixtureWithoutEnd->isAfter('1954-06-06'));

        // During start
        $this->assertFalse($this->fixture->isAfter('1954-06-07'));
        $this->assertTrue($this->fixtureWithoutFrom->isAfter('1954-06-07'));
        $this->assertFalse($this->fixtureWithoutEnd->isAfter('1954-06-07'));

        // During
        $this->assertFalse($this->fixture->isAfter('1960-02-23'));
        $this->assertTrue($this->fixtureWithoutFrom->isAfter('1960-02-23'));
        $this->assertFalse($this->fixtureWithoutEnd->isAfter('1960-02-23'));

        // During end
        $this->assertFalse($this->fixture->isAfter('1970-01-01'));
        $this->assertFalse($this->fixtureWithoutFrom->isAfter('1970-01-01'));
        $this->assertFalse($this->fixtureWithoutEnd->isAfter('1970-01-01'));

        // After
        $this->assertFalse($this->fixture->isAfter('1970-01-03'));
        $this->assertFalse($this->fixtureWithoutFrom->isAfter('1970-01-03'));
        $this->assertFalse($this->fixtureWithoutEnd->isAfter('1970-01-03'));
    }

    public function testNotCompliant(): void
    {
        $this->expectException(NotCompliant::class);

        new DateInterval(null, null);
    }

    public function testNotCompliantDateInvert(): void
    {
        $this->expectException(NotCompliant::class);

        DateInterval::make(
            '1970-01-01',
            '1954-06-07'
        );
    }

    public function testWithinRange(): void
    {
        $range = new Range('1950-01-01', '1980-12-31');
        $interval = DateInterval::make('1954-06-07', '1970-01-01', $range);

        $this->assertSame($range, $interval->range);
    }

    public function testFromBelowMin(): void
    {
        $this->expectException(NotCompliant::class);
        $this->expectExceptionMessage('Min value : 1950-01-01');

        DateInterval::make('1949-12-31', '1970-01-01', new Range('1950-01-01', '1980-12-31'));
    }

    public function testToAboveMax(): void
    {
        $this->expectException(NotCompliant::class);
        $this->expectExceptionMessage('Max value : 1980-12-31');

        DateInterval::make('1954-06-07', '1981-01-01', new Range('1950-01-01', '1980-12-31'));
    }

    public function testOpenSideIgnored(): void
    {
        $range = new Range('1950-01-01', '1980-12-31');

        $this->assertNull(DateInterval::make(null, '1970-01-01', $range)->from);
        $this->assertNull(DateInterval::make('1954-06-07', null, $range)->to);
    }

    public function testWithoutRange(): void
    {
        $this->assertNull($this->fixture->range);
    }
}
