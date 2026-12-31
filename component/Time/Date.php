<?php

declare(strict_types=1);

namespace Phant\DataStructure\Time;

use Phant\DataStructure\Range\Date as Range;

class Date extends DateTime
{
    public function __construct(
        int|string $date,
        string $format = 'Y-m-d',
        ?\DateTimeZone $timezone = null,
        ?Range $range = null
    ) {
        parent::__construct($date, $format, $timezone, $range);
    }

    protected static function resetPrecision(
        \DateTimeImmutable $dateTime
    ): \DateTimeImmutable {
        return $dateTime->setTime(0, 0, 0);
    }
}
