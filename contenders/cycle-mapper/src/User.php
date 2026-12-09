<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\CycleMapper;

use Cycle\ORM\Reference\ReferenceInterface;

final class User
{
    public ?int $id = null;
    public string $name;
    public string $email;
    public int $age;

    /** @var ReferenceInterface|list<Post> A promise until loaded. */
    public ReferenceInterface|array $posts = [];
}
