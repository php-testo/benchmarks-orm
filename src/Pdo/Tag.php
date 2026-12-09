<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Pdo;

final class Tag
{
    public int $id;
    public string $name;

    /**
     * @param array<string, mixed> $row
     */
    public static function fromRow(array $row): self
    {
        $tag = new self();
        $tag->id = (int) $row['id'];
        $tag->name = $row['name'];

        return $tag;
    }
}
