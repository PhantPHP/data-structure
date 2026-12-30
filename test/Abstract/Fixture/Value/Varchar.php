<?php

declare(strict_types=1);

namespace Test\Abstract\Fixture\Value;

class Varchar extends \Phant\DataStructure\Abstract\Value\Varchar
{
    public function __construct(
        $value
    ) {
        parent::__construct(
            $value,
            '/^[a-zA-Z !]{2,}$/'
        );
    }
}
