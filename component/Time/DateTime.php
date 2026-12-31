<?php

declare(strict_types=1);

namespace Phant\DataStructure\Time;

use Phant\DataStructure\Range\DateTime as Range;
use Phant\Error\NotCompliant;

class DateTime extends \DateTimeImmutable
{
    public readonly int $time;
    public readonly string $date;
    public readonly ?string $format;
    public readonly ?Range $range;

    public function __construct(
        int|string $date,
        string $format = 'Y-m-d H:i:s',
        ?\DateTimeZone $timezone = null,
        ?Range $range = null
    ) {
        $dateTime = null;
        if (is_int($date)) {
            $dateTime = (new \DateTimeImmutable('now', $timezone))->setTimestamp($date);
        }

        if (is_string($date)) {
            try {
                $dateTime = new \DateTimeImmutable($date, $timezone);
            } catch (\DateMalformedStringException) {
            }
        }

        if (!$dateTime) {
            throw new NotCompliant('Not compliant datetime : "' . $date . '"');
        }

        $dateTime = static::resetPrecision($dateTime);

        $range?->check($dateTime);

        $this->range = $range;
        $this->date = $dateTime->format($format);
        $this->time = $dateTime->getTimestamp();
        $this->format = $format;

        parent::__construct(
            $dateTime->format('Y-m-d H:i:s'),
            $dateTime->getTimezone()
        );
    }

    protected static function resetPrecision(
        \DateTimeImmutable $dateTime
    ): \DateTimeImmutable {
        return $dateTime;
    }

    /**
     * @param string|int|DateTime $date
     * @param bool $strict If set to false the same time will return true
     */
    public function isBefore(
        string|int|self $date,
        bool $strict = true
    ): bool {
        if (is_string($date) || is_int($date)) {
            $date = static::resetPrecision(new self($date));
        }

        $current = static::resetPrecision($this);

        return $strict ? $current < $date : $current <= $date;
    }

    public function isCurrent(
        string|int|self $date
    ): bool {
        if (is_string($date) || is_int($date)) {
            $date = static::resetPrecision(new self($date));
        }

        if ($date != static::resetPrecision($this)) {
            return false;
        }

        return true;
    }

    /**
     * @param string|int|DateTime $date
     * @param bool $strict If set to false the same time will return true
     */
    public function isAfter(
        string|int|self $date,
        bool $strict = true
    ): bool {
        if (is_string($date) || is_int($date)) {
            $date = static::resetPrecision(new self($date));
        }

        $current = static::resetPrecision($this);

        return $strict ? $current > $date : $current >= $date;
    }

    public function getUtc(
    ): string {
        return gmdate('Y-m-d\TH:i:s\Z', $this->time + date('Z', $this->time));
    }

    public function __toString(
    ) {
        return $this->format($this->format);
    }
}
