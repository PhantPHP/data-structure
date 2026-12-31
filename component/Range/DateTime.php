<?php

declare(strict_types=1);

namespace Phant\DataStructure\Range;

use Phant\DataStructure\Time\DateTime as TimeDateTime;
use Phant\Error\NotCompliant;

class DateTime
{
    public readonly ?TimeDateTime $min;
    public readonly ?TimeDateTime $max;

    public function __construct(
        null|int|string|TimeDateTime $min = null,
        null|int|string|TimeDateTime $max = null,
    ) {
        $this->min = $min !== null ? static::convert($min) : null;
        $this->max = $max !== null ? static::convert($max) : null;

        if ($this->min === null && $this->max === null) {
            throw new NotCompliant('min or max must be defined');
        }

        if ($this->min !== null && $this->max !== null && static::compare($this->min, $this->max) > 0) {
            throw new NotCompliant('min must be below or equal to max');
        }
    }

    public function check(
        \DateTimeInterface $value
    ): void {
        if ($this->min !== null && static::compare($value, $this->min) < 0) {
            throw new NotCompliant('Min value : ' . $this->min);
        }

        if ($this->max !== null && static::compare($value, $this->max) > 0) {
            throw new NotCompliant('Max value : ' . $this->max);
        }
    }

    protected static function compare(
        \DateTimeInterface $value,
        \DateTimeInterface $bound
    ): int {
        return $value->getTimestamp() <=> $bound->getTimestamp();
    }

    protected static function convert(
        int|string|TimeDateTime $value
    ): TimeDateTime {
        return $value instanceof TimeDateTime ? $value : new TimeDateTime($value);
    }
}
