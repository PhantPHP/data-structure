<?php

declare(strict_types=1);

namespace Phant\DataStructure\Abstract\Value;

use Phant\Error\NotCompliant;

abstract class Varchar
{
    public function __construct(
        public readonly string $value,
        public readonly ?string $pattern = null
    ) {
        if ($pattern !== null && !preg_match($pattern, $value)) {
            throw new NotCompliant('Value : ' . $value);
        }
    }

    public function __toString(
    ): string {
        return $this->value;
    }

    public function addNonBreakingSpace(
    ): string {
        return str_replace(' ', "\xC2\xA0", $this->value);
    }
}
