<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Eloquent;

use DbInterop\Benchmarks\Database;
use DbInterop\Benchmarks\Dataset;
use DbInterop\Benchmarks\OrmBench;
use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Connection;

/**
 * Eloquent is an ActiveRecord ORM without an identity map: {@see clear()} has nothing to forget, a refetch builds
 * new models, and a lazy relation queries once per model. Eager relations load with a second query.
 */
final class EloquentBench extends OrmBench
{
    private Connection $connection;

    protected function boot(): void
    {
        $capsule = new Capsule();
        $capsule->addConnection(self::connection());
        $capsule->setAsGlobal();
        $capsule->bootEloquent();
        $this->connection = $capsule->getConnection();
        Database::isMemory() and Dataset::load(fn(string $sql): bool => $this->connection->statement($sql));
    }

    protected function clear(): void {}

    protected function rollback(\Closure $callback): void
    {
        $this->connection->beginTransaction();
        try {
            $callback();
        } finally {
            $this->connection->rollBack();
        }
    }

    protected function findUser(int $id): object
    {
        return User::query()->find($id);
    }

    protected function users(int $limit): iterable
    {
        return User::query()->orderBy('id')->limit($limit)->get();
    }

    protected function userRows(int $limit): array
    {
        return User::query()->toBase()->orderBy('id')->limit($limit)->get()->all();
    }

    protected function posts(int $limit): iterable
    {
        return Post::query()->orderBy('id')->limit($limit)->get();
    }

    protected function postsWithAuthors(int $limit): iterable
    {
        return Post::query()->with('author')->orderBy('id')->limit($limit)->get();
    }

    protected function usersWithPosts(int $maxId): iterable
    {
        return User::query()->with('posts')->where('id', '<=', $maxId)->get();
    }

    protected function articlesWithTags(int $maxId): iterable
    {
        return Article::query()->with('tags')->where('id', '<=', $maxId)->get();
    }

    protected function articleTags(object $article): iterable
    {
        return $article->tags;
    }

    protected function authorName(object $post): string
    {
        return $post->author->name;
    }

    protected function userPosts(object $user): iterable
    {
        return $user->posts;
    }

    protected function insertUsers(int $count): void
    {
        for ($i = 0; $i < $count; ++$i) {
            self::newUser($i)->save();
        }
    }

    protected function insertUsersWithPosts(int $users, int $postsEach): void
    {
        for ($i = 0; $i < $users; ++$i) {
            $user = self::newUser($i);
            $user->save();
            $posts = [];
            for ($j = 0; $j < $postsEach; ++$j) {
                $posts[] = new Post(Dataset::newPost($j) + ['created_at' => new \DateTimeImmutable(Dataset::DATE)]);
            }
            $user->posts()->saveMany($posts);
        }
    }

    protected function renameUsers(int $count): void
    {
        foreach ($this->users($count) as $user) {
            $user->name .= ' (edited)';
            $user->save();
        }
    }

    protected function deletePosts(int $count): void
    {
        foreach ($this->posts($count) as $post) {
            $post->delete();
        }
    }

    private static function newUser(int $i): User
    {
        return new User(Dataset::newUser($i) + ['created_at' => new \DateTimeImmutable(Dataset::DATE)]);
    }

    /**
     * @return array<string, mixed>
     */
    private static function connection(): array
    {
        return match (Database::driver()) {
            'sqlite' => ['driver' => 'sqlite', 'database' => ':memory:'],
            'pgsql', 'mysql' => [
                'driver' => Database::driver(),
                'host' => Database::host(),
                'port' => Database::port(),
                'database' => Database::name(),
                'username' => Database::user(),
                'password' => Database::password(),
                'charset' => Database::driver() === 'mysql' ? 'utf8mb4' : 'utf8',
            ],
        };
    }
}
