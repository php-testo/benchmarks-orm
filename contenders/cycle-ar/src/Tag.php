<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\CycleAr;

use Cycle\ActiveRecord\ActiveRecord;

class Tag extends ActiveRecord
{
    public ?int $id = null;
    public string $name;
}
