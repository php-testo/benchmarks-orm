<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Yii;

use DbInterop\Benchmarks\Database;
use DbInterop\Benchmarks\Dataset;
use DbInterop\Benchmarks\OrmBench;
use Yiisoft\Db\Connection\ConnectionInterface;
use Yiisoft\Db\Connection\ConnectionProvider;
use Yiisoft\Db\Mysql;
use Yiisoft\Db\Pgsql;
use Yiisoft\Db\Sqlite;

/**
 * Yii 3 ActiveRecord has no identity map: {@see clear()} has nothing to forget, and a lazy relation queries once per
 * record. Eager relations load with a second query. Table schemas are read once per connection.
 */
final class YiiBench extends OrmBench
{
    private ConnectionInterface $db;

    protected function boot(): void
    {
        $this->db = match (Database::driver()) {
            'sqlite' => new Sqlite\Connection(new Sqlite\Driver(Database::dsn())),
            'pgsql' => new Pgsql\Connection(new Pgsql\Driver(Database::dsn(), Database::user(), Database::password())),
            'mysql' => new Mysql\Connection(new Mysql\Driver(Database::dsn(), Database::user(), Database::password())),
        };
        ConnectionProvider::set($this->db);
        Database::isMemory() and Dataset::load(fn(string $sql): int => $this->db->createCommand($sql)->execute());
    }

    protected function clear(): void {}

    protected function rollback(\Closure $callback): void
    {
        $transaction = $this->db->beginTransaction();
        try {
            $callback();
        } finally {
            $transaction->rollBack();
        }
    }

    protected function findUser(int $id): object
    {
        return User::query()->findByPk($id);
    }

    protected function users(int $limit): iterable
    {
        return User::query()->orderBy('id')->limit($limit)->all();
    }

    protected function userRows(int $limit): array
    {
        return User::query()->orderBy('id')->limit($limit)->asArray()->all();
    }

    protected function posts(int $limit): iterable
    {
        return Post::query()->orderBy('id')->limit($limit)->all();
    }

    protected function postsWithAuthors(int $limit): iterable
    {
        return Post::query()->with('author')->orderBy('id')->limit($limit)->all();
    }

    protected function usersWithPosts(int $maxId): iterable
    {
        return User::query()->with('posts')->where(['<=', 'id', $maxId])->all();
    }

    protected function articlesWithTags(int $maxId): iterable
    {
        return Article::query()->with('tags')->where(['<=', 'id', $maxId])->all();
    }

    protected function articleTags(object $article): iterable
    {
        return $article->tags();
    }

    protected function authorName(object $post): string
    {
        return $post->author()->name;
    }

    protected function userPosts(object $user): iterable
    {
        return $user->posts();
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
            for ($j = 0; $j < $postsEach; ++$j) {
                $post = new Post();
                ['title' => $post->title, 'body' => $post->body] = Dataset::newPost($j);
                $post->created_at = new \DateTimeImmutable(Dataset::DATE);
                $post->user_id = $user->id;
                $post->save();
            }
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
        $user = new User();
        ['name' => $user->name, 'email' => $user->email, 'age' => $user->age] = Dataset::newUser($i);
        $user->created_at = new \DateTimeImmutable(Dataset::DATE);

        return $user;
    }
}
