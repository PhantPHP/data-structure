<?php

declare(strict_types=1);

namespace Test\Time\Fixture;

use Phant\DataStructure\Range\Date as Range;

class BoundedDate extends \Phant\DataStructure\Time\Date
{
    public function __construct(
        int|string $date
    ) {
        parent::__construct(
            $date,
            range: new Range('1900-01-01', '2000-12-31')
        );
    }
}
