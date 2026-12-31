<?php

declare(strict_types=1);

namespace Phant\DataStructure\Range;

use Phant\DataStructure\Time\Date as TimeDate;
use Phant\DataStructure\Time\DateTime as TimeDateTime;

class Date extends DateTime
{
    public function __construct(
        null|int|string|TimeDateTime $min = null,
        null|int|string|TimeDateTime $max = null,
    ) {
        parent::__construct($min, $max);
    }

    protected static function convert(
        int|string|TimeDateTime $value
    ): TimeDateTime {
        if ($value instanceof TimeDate) {
            return $value;
        }

        if ($value instanceof TimeDateTime) {
            return new TimeDate($value->format('Y-m-d'));
        }

        return new TimeDate($value);
    }

    protected static function compare(
        \DateTimeInterface $value,
        \DateTimeInterface $bound
    ): int {
        return $value->format('Y-m-d') <=> $bound->format('Y-m-d');
    }
}
