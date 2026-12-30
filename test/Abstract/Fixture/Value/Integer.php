<?php

declare(strict_types=1);

namespace Test\Abstract\Fixture\Value;

use Phant\DataStructure\Range\Integer as Range;

class Integer extends \Phant\DataStructure\Abstract\Value\Integer
{
    public function __construct(
        $value
    ) {
        parent::__construct(
            $value,
            new Range(-127, 127)
        );
    }
}
