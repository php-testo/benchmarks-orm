<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\CycleMapper;

use Cycle\ORM\Reference\ReferenceInterface;

final class Article
{
    public ?int $id = null;
    public string $title;

    /** @var ReferenceInterface|list<Tag> A promise until loaded. */
    public ReferenceInterface|array $tags = [];
}
