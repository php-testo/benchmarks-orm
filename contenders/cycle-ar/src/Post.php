<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\CycleAr;

use Cycle\ActiveRecord\ActiveRecord;

class Post extends ActiveRecord
{
    public ?int $id = null;
    public ?int $userId = null;
    public User $author;
    public string $title;
    public string $body;
}
