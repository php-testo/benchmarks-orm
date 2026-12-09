<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\CycleMapper;

use Cycle\ORM\Reference\ReferenceInterface;

final class Post
{
    public ?int $id = null;
    public ?int $userId = null;

    /** A promise until loaded. */
    public ReferenceInterface|User $author;

    public string $title;
    public string $body;
}
