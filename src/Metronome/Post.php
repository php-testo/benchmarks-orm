<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Metronome;

final class Post
{
    public ?int $id = null;
    public string $title;
    public string $body;

    /** The author, or a {@see Reference} to it until it is loaded. */
    public User|Reference|null $author = null;
}
