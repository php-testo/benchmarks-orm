<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\CakePhp;

use Cake\Database\Connection;
use Cake\Database\Driver;
use Cake\Datasource\ConnectionManager;
use Cake\ORM\TableRegistry;
use DbInterop\Benchmarks\Database;
use DbInterop\Benchmarks\Dataset;
use DbInterop\Benchmarks\OrmBench;

/**
 * CakePHP ORM has no identity map, so {@see clear()} has nothing to forget, and no lazy relations: a relation that
 * was not contained is loaded with `loadInto()`, one query per entity. A contained belongs-to joins into the query,
 * a has-many loads with a second query. Lists are written with `saveMany()` and `deleteMany()`: one statement per
 * entity, the whole list in one transaction. Table schemas are read once per table.
 */
final class CakePhpBench extends OrmBench
{
    private Connection $db;
    private UsersTable $users;
    private PostsTable $posts;
    private ArticlesTable $articles;

    protected function boot(): void
    {
        ConnectionManager::setConfig('default', ['className' => Connection::class] + match (Database::driver()) {
            'sqlite' => ['driver' => Driver\Sqlite::class, 'database' => ':memory:'],
            'pgsql' => ['driver' => Driver\Postgres::class] + self::server(),
            'mysql' => ['driver' => Driver\Mysql::class, 'encoding' => 'utf8mb4'] + self::server(),
        });
        $this->db = ConnectionManager::get('default');
        $locator = TableRegistry::getTableLocator();
        $this->users = $locator->get('Users', ['className' => UsersTable::class]);
        $this->posts = $locator->get('Posts', ['className' => PostsTable::class]);
        $this->articles = $locator->get('Articles', ['className' => ArticlesTable::class]);
        Database::isMemory() and Dataset::load(fn(string $sql): int => $this->db->execute($sql)->rowCount());
    }

    protected function clear(): void {}

    protected function rollback(\Closure $callback): void
    {
        $this->db->begin();
        try {
            $callback();
        } finally {
            $this->db->rollback();
        }
    }

    protected function findUser(int $id): object
    {
        return $this->users->get($id);
    }

    protected function users(int $limit): iterable
    {
        return $this->users->find()->orderBy(['id' => 'ASC'])->limit($limit)->all();
    }

    protected function userRows(int $limit): array
    {
        return $this->users->find()->orderBy(['id' => 'ASC'])->limit($limit)->disableHydration()->toArray();
    }

    protected function posts(int $limit): iterable
    {
        return $this->posts->find()->orderBy(['Posts.id' => 'ASC'])->limit($limit)->all();
    }

    protected function postsWithAuthors(int $limit): iterable
    {
        return $this->posts->find()->contain(['Authors'])->orderBy(['Posts.id' => 'ASC'])->limit($limit)->all();
    }

    protected function usersWithPosts(int $maxId): iterable
    {
        return $this->users->find()->contain(['Posts'])->where(['id <=' => $maxId])->all();
    }

    protected function articlesWithTags(int $maxId): iterable
    {
        return $this->articles->find()->contain(['Tags'])->where(['Articles.id <=' => $maxId])->all();
    }

    protected function articleTags(object $article): iterable
    {
        return $article->tags;
    }

    protected function authorName(object $post): string
    {
        $post->author ?? $this->posts->loadInto($post, ['Authors']);

        return $post->author->name;
    }

    protected function userPosts(object $user): iterable
    {
        return $user->posts;
    }

    protected function insertUsers(int $count): void
    {
        $users = [];
        for ($i = 0; $i < $count; ++$i) {
            $users[] = $this->newUser($i);
        }
        $this->users->saveManyOrFail($users);
    }

    protected function insertUsersWithPosts(int $users, int $postsEach): void
    {
        $entities = [];
        for ($i = 0; $i < $users; ++$i) {
            $user = $this->newUser($i);
            $posts = [];
            for ($j = 0; $j < $postsEach; ++$j) {
                $post = $this->posts->newEmptyEntity();
                ['title' => $post->title, 'body' => $post->body] = Dataset::newPost($j);
                $post->created_at = new \DateTimeImmutable(Dataset::DATE);
                $posts[] = $post;
            }
            $user->posts = $posts;
            $entities[] = $user;
        }
        $this->users->saveManyOrFail($entities);
    }

    protected function renameUsers(int $count): void
    {
        $users = $this->users($count)->toList();
        foreach ($users as $user) {
            $user->name .= ' (edited)';
        }
        $this->users->saveManyOrFail($users);
    }

    protected function deletePosts(int $count): void
    {
        $this->posts->deleteManyOrFail($this->posts($count));
    }

    /**
     * @return array{host: string, port: int, database: string, username: string, password: string}
     */
    private static function server(): array
    {
        return [
            'host' => Database::host(),
            'port' => Database::port(),
            'database' => Database::name(),
            'username' => Database::user(),
            'password' => Database::password(),
        ];
    }

    private function newUser(int $i): User
    {
        $user = $this->users->newEmptyEntity();
        ['name' => $user->name, 'email' => $user->email, 'age' => $user->age] = Dataset::newUser($i);
        $user->created_at = new \DateTimeImmutable(Dataset::DATE);

        return $user;
    }
}
