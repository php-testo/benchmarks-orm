<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Pdo;

use DbInterop\Benchmarks\Database;
use DbInterop\Benchmarks\Dataset;
use DbInterop\Benchmarks\OrmBench;

/**
 * Hand-written PDO code mapping rows onto plain objects: the floor no ORM can go below.
 * It runs in the same PHPBench run as each ORM, so the ORM results can be read relative to it.
 */
final class PdoBench extends OrmBench
{
    private \PDO $pdo;

    /** @var array<string, \PDOStatement> */
    private array $statements = [];

    /** PostgreSQL returns the new id from the INSERT itself; `lastInsertId()` would cost a second round trip. */
    private bool $returning = false;

    /** @var array<int, User> Authors loaded on demand since the last {@see clear()}. */
    private array $authors = [];

    protected function boot(): void
    {
        $this->pdo = Database::pdo();
        Database::isMemory() and Dataset::load(fn(string $sql): int|false => $this->pdo->exec($sql));
        $this->returning = Database::driver() === 'pgsql';
    }

    protected function clear(): void
    {
        $this->authors = [];
    }

    protected function rollback(\Closure $callback): void
    {
        $this->pdo->beginTransaction();
        try {
            $callback();
        } finally {
            $this->pdo->rollBack();
        }
    }

    protected function findUser(int $id): object
    {
        $statement = $this->statement('SELECT * FROM users WHERE id = ?');
        $statement->execute([$id]);

        return User::fromRow($statement->fetch());
    }

    protected function users(int $limit): iterable
    {
        return \array_map(User::fromRow(...), $this->userRows($limit));
    }

    protected function userRows(int $limit): array
    {
        $statement = $this->statement('SELECT * FROM users ORDER BY id LIMIT ?');
        $statement->bindValue(1, $limit, \PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    protected function posts(int $limit): iterable
    {
        $statement = $this->statement('SELECT * FROM posts ORDER BY id LIMIT ?');
        $statement->bindValue(1, $limit, \PDO::PARAM_INT);
        $statement->execute();

        return \array_map(Post::fromRow(...), $statement->fetchAll());
    }

    protected function postsWithAuthors(int $limit): iterable
    {
        $statement = $this->statement(
            'SELECT p.*, u.name AS u_name, u.email AS u_email, u.age AS u_age, u.created_at AS u_created_at
            FROM posts p JOIN users u ON u.id = p.user_id ORDER BY p.id LIMIT ?',
        );
        $statement->bindValue(1, $limit, \PDO::PARAM_INT);
        $statement->execute();

        $users = [];
        $posts = [];
        foreach ($statement->fetchAll() as $row) {
            $post = Post::fromRow($row);
            $post->author = $users[$post->userId] ??= User::fromRow([
                'id' => $row['user_id'],
                'name' => $row['u_name'],
                'email' => $row['u_email'],
                'age' => $row['u_age'],
                'created_at' => $row['u_created_at'],
            ]);
            $posts[] = $post;
        }

        return $posts;
    }

    protected function usersWithPosts(int $maxId): iterable
    {
        $statement = $this->statement('SELECT * FROM users WHERE id <= ?');
        $statement->execute([$maxId]);
        $users = [];
        foreach ($statement->fetchAll() as $row) {
            $user = User::fromRow($row);
            $users[$user->id] = $user;
        }

        $statement = $this->statement('SELECT * FROM posts WHERE user_id <= ?');
        $statement->execute([$maxId]);
        foreach ($statement->fetchAll() as $row) {
            $post = Post::fromRow($row);
            $post->author = $users[$post->userId];
            $users[$post->userId]->posts[] = $post;
        }

        return $users;
    }

    /**
     * One object per tag, shared by every article that has it, as an identity map would.
     */
    protected function articlesWithTags(int $maxId): iterable
    {
        $statement = $this->statement('SELECT * FROM articles WHERE id <= ?');
        $statement->execute([$maxId]);
        $articles = [];
        foreach ($statement->fetchAll() as $row) {
            $article = Article::fromRow($row);
            $articles[$article->id] = $article;
        }

        $statement = $this->statement(
            'SELECT l.article_id, t.id, t.name FROM article_tag l JOIN tags t ON t.id = l.tag_id WHERE l.article_id <= ?',
        );
        $statement->execute([$maxId]);
        $tags = [];
        foreach ($statement->fetchAll() as $row) {
            $articles[(int) $row['article_id']]->tags[] = $tags[$row['id']] ??= Tag::fromRow($row);
        }

        return $articles;
    }

    protected function articleTags(object $article): iterable
    {
        return $article->tags;
    }

    /**
     * Loads an author on first access and reuses it for the other posts, as an identity map would.
     */
    protected function authorName(object $post): string
    {
        \assert($post instanceof Post);
        $post->author ??= $this->authors[$post->userId] ??= $this->findUser($post->userId);

        return $post->author->name;
    }

    protected function userPosts(object $user): iterable
    {
        return $user->posts;
    }

    protected function insertUsers(int $count): void
    {
        for ($i = 0; $i < $count; ++$i) {
            $this->insertUser($i);
        }
    }

    protected function insertUsersWithPosts(int $users, int $postsEach): void
    {
        for ($i = 0; $i < $users; ++$i) {
            $user = $this->insertUser($i);
            for ($j = 0; $j < $postsEach; ++$j) {
                $post = new Post();
                ['title' => $post->title, 'body' => $post->body] = Dataset::newPost($j);
                $post->createdAt = new \DateTimeImmutable(Dataset::DATE);
                $post->author = $user;
                $post->userId = $user->id;
                $post->id = $this->insert(
                    'INSERT INTO posts (user_id, title, body, created_at) VALUES (?, ?, ?, ?)',
                    [$user->id, $post->title, $post->body, $post->createdAt->format('Y-m-d H:i:s')],
                );
                $user->posts[] = $post;
            }
        }
    }

    protected function renameUsers(int $count): void
    {
        $update = $this->statement('UPDATE users SET name = ? WHERE id = ?');
        foreach ($this->users($count) as $user) {
            $user->name .= ' (edited)';
            $update->execute([$user->name, $user->id]);
        }
    }

    protected function deletePosts(int $count): void
    {
        $delete = $this->statement('DELETE FROM posts WHERE id = ?');
        foreach ($this->posts($count) as $post) {
            $delete->execute([$post->id]);
        }
    }

    private function insertUser(int $i): User
    {
        $user = new User();
        ['name' => $user->name, 'email' => $user->email, 'age' => $user->age] = Dataset::newUser($i);
        $user->createdAt = new \DateTimeImmutable(Dataset::DATE);
        $user->id = $this->insert(
            'INSERT INTO users (name, email, age, created_at) VALUES (?, ?, ?, ?)',
            [$user->name, $user->email, $user->age, $user->createdAt->format('Y-m-d H:i:s')],
        );

        return $user;
    }

    /**
     * Runs an INSERT and returns the new id.
     */
    private function insert(string $sql, array $params): int
    {
        if ($this->returning) {
            $statement = $this->statement($sql . ' RETURNING id');
            $statement->execute($params);

            return (int) $statement->fetchColumn();
        }

        $this->statement($sql)->execute($params);

        return (int) $this->pdo->lastInsertId();
    }

    private function statement(string $sql): \PDOStatement
    {
        return $this->statements[$sql] ??= $this->pdo->prepare($sql);
    }
}
