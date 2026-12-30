<?php

declare(strict_types=1);

namespace Test\Abstract\Fixture\Value;

use Phant\DataStructure\Range\Decimal as Range;

class Decimal extends \Phant\DataStructure\Abstract\Value\Decimal
{
    public function __construct(
        $value
    ) {
        parent::__construct(
            $value,
            new Range(-127.0, 127.0)
        );
    }
}
