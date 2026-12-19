<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Metronome;

final class User
{
    public ?int $id = null;
    public string $name;
    public string $email;
    public int $age;

    /** @var list<Post> */
    public array $posts = [];
}
