<?php

declare(strict_types=1);

namespace Phant\DataStructure\Range;

use Phant\Error\NotCompliant;

class Integer
{
    public function __construct(
        public readonly ?int $min = null,
        public readonly ?int $max = null,
    ) {
        if($min === null && $max === null){
            throw new NotCompliant('min or max must be defined');
        }
        
        if ($min !== null && $max !== null && $min > $max) {
            throw new NotCompliant('min must be below or equal to max');
        }
    }
}
