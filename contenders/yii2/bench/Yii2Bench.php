<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Yii2;

use DbInterop\Benchmarks\Database;
use DbInterop\Benchmarks\Dataset;
use DbInterop\Benchmarks\OrmBench;
use yii\db\Connection;

/**
 * Yii 2 ActiveRecord has no identity map: {@see clear()} has nothing to forget, and a lazy relation queries once per
 * record. Eager relations load with a second query. Table schemas are read once per connection.
 *
 * Query logging and profiling are on by default in Yii 2 and are turned off here, as the Yii guide advises for
 * production: the other contenders keep no query log either.
 */
final class Yii2Bench extends OrmBench
{
    private Connection $db;

    protected function boot(): void
    {
        $this->db = new Connection([
            'dsn' => Database::dsn(),
            'username' => Database::user(),
            'password' => Database::password(),
            'enableLogging' => false,
            'enableProfiling' => false,
        ]);
        $this->db->open();
        Record::$connection = $this->db;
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
        return User::findOne($id);
    }

    protected function users(int $limit): iterable
    {
        return User::find()->orderBy('id')->limit($limit)->all();
    }

    protected function userRows(int $limit): array
    {
        return User::find()->orderBy('id')->limit($limit)->asArray()->all();
    }

    protected function posts(int $limit): iterable
    {
        return Post::find()->orderBy('id')->limit($limit)->all();
    }

    protected function postsWithAuthors(int $limit): iterable
    {
        return Post::find()->with('author')->orderBy('id')->limit($limit)->all();
    }

    protected function usersWithPosts(int $maxId): iterable
    {
        return User::find()->with('posts')->where(['<=', 'id', $maxId])->all();
    }

    protected function articlesWithTags(int $maxId): iterable
    {
        return Article::find()->with('tags')->where(['<=', 'id', $maxId])->all();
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
            for ($j = 0; $j < $postsEach; ++$j) {
                $post = new Post();
                ['title' => $post->title, 'body' => $post->body] = Dataset::newPost($j);
                $post->created_at = Dataset::DATE;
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
        $user->created_at = Dataset::DATE;

        return $user;
    }
}
