<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\CycleAr;

use Cycle\ActiveRecord\ActiveRecord;

class Article extends ActiveRecord
{
    public ?int $id = null;
    public string $title;

    /** @var list<Tag> */
    public array $tags = [];
}
