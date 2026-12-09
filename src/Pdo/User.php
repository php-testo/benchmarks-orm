<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Pdo;

final class User
{
    public ?int $id = null;
    public string $name;
    public string $email;
    public int $age;

    /** @var list<Post> */
    public array $posts = [];

    /**
     * @param array<string, mixed> $row
     */
    public static function fromRow(array $row): self
    {
        $user = new self();
        $user->id = (int) $row['id'];
        $user->name = $row['name'];
        $user->email = $row['email'];
        $user->age = (int) $row['age'];

        return $user;
    }
}
