<?php

declare(strict_types=1);

namespace Phant\DataStructure\Abstract\Value;

use Phant\Error\NotCompliant;
use Phant\DataStructure\Range\Decimal as Range;

abstract class Decimal
{
    public function __construct(
        public readonly float $value,
        public readonly ?Range $range = null
    ) {
        if ($range?->min !== null && $value < $range->min) {
            throw new NotCompliant('Min value : ' . $range->min);
        }

        if ($range?->max !== null && $value > $range->max) {
            throw new NotCompliant('Max value : ' . $range->max);
        }
    }
}
