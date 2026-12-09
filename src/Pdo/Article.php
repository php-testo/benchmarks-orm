<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Pdo;

final class Article
{
    public int $id;
    public string $title;

    /** @var list<Tag> */
    public array $tags = [];

    /**
     * @param array<string, mixed> $row
     */
    public static function fromRow(array $row): self
    {
        $article = new self();
        $article->id = (int) $row['id'];
        $article->title = $row['title'];

        return $article;
    }
}
