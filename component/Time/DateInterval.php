<?php

declare(strict_types=1);

namespace Phant\DataStructure\Time;

use Phant\DataStructure\Range\Date as Range;
use Phant\DataStructure\Range\DateTime as DateTimeRange;
use Phant\DataStructure\Time\Date;

class DateInterval extends DateTimeInterval
{
    public function __construct(
        ?Date $from,
        ?Date $to,
        ?Range $range = null
    ) {
        parent::__construct(
            $from,
            $to,
            $range
        );
    }

    public static function make(
        null|int|string $from,
        null|int|string $to,
        ?DateTimeRange $range = null
    ): static {
        if (is_string($from) || is_int($from)) {
            $from = new Date($from);
        }

        if (is_string($to) || is_int($to)) {
            $to = new Date($to);
        }

        return new static(
            $from,
            $to,
            $range
        );
    }
}
