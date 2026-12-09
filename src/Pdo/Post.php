<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Pdo;

final class Post
{
    public ?int $id = null;
    public int $userId;
    public ?User $author = null;
    public string $title;
    public string $body;

    /**
     * @param array<string, mixed> $row
     */
    public static function fromRow(array $row): self
    {
        $post = new self();
        $post->id = (int) $row['id'];
        $post->userId = (int) $row['user_id'];
        $post->title = $row['title'];
        $post->body = $row['body'];

        return $post;
    }
}
