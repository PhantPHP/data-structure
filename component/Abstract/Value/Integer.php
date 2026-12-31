<?php

declare(strict_types=1);

namespace Phant\DataStructure\Abstract\Value;

use Phant\DataStructure\Range\Integer as Range;

abstract class Integer
{
    public function __construct(
        public readonly int $value,
        public readonly ?Range $range = null
    ) {
        $range?->check($value);
    }
}
