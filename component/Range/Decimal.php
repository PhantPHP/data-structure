<?php

declare(strict_types=1);

namespace Phant\DataStructure\Range;

use Phant\Error\NotCompliant;

class Decimal
{
    public function __construct(
        public readonly ?float $min = null,
        public readonly ?float $max = null,
    ) {
        if ($min === null && $max === null) {
            throw new NotCompliant('min or max must be defined');
        }

        if ($min !== null && $max !== null && $min > $max) {
            throw new NotCompliant('min must be below or equal to max');
        }
    }

    public function check(float $value): void
    {
        if ($this?->min !== null && $value < $this->min) {
            throw new NotCompliant('Min value : ' . $this->min);
        }

        if ($this?->max !== null && $value > $this->max) {
            throw new NotCompliant('Max value : ' . $this->max);
        }
    }

}
