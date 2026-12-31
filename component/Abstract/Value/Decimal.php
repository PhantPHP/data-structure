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
        $range?->check($value);
    }
}
