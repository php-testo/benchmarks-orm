<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Metronome;

final class Article
{
    public ?int $id = null;
    public string $title;

    /** @var list<Tag> */
    public array $tags = [];
}
