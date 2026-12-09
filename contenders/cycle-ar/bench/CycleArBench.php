<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\CycleAr;

use Cycle\ActiveRecord\Facade;
use Cycle\Database\Config;
use Cycle\Database\DatabaseInterface;
use Cycle\Database\DatabaseManager;
use Cycle\Database\DatabaseProviderInterface;
use Cycle\ORM\Factory;
use Cycle\ORM\Mapper\Mapper;
use Cycle\ORM\ORM;
use Cycle\ORM\ORMInterface;
use Cycle\ORM\Relation;
use Cycle\ORM\Schema;
use Cycle\ORM\Select;
use Cycle\Transaction\Internal\TransactionImpl;
use Cycle\Transaction\Transaction;
use DbInterop\Benchmarks\Database;
use DbInterop\Benchmarks\Dataset;
use DbInterop\Benchmarks\OrmBench;
use Spiral\Core\Container;

/**
 * Cycle ORM through `cycle/active-record`: entities extend `ActiveRecord` and save or delete themselves, one record
 * per call, as Eloquent and Yii do. The identity map, eager JOINs and lazy proxies are those of the ORM underneath.
 */
final class CycleArBench extends OrmBench
{
    private ORM $orm;
    private DatabaseInterface $db;

    protected function boot(): void
    {
        $dbal = new DatabaseManager(new Config\DatabaseConfig([
            'default' => 'default',
            'databases' => ['default' => ['connection' => 'main']],
            'connections' => ['main' => self::connection()],
        ]));
        $this->db = $dbal->database();
        Database::isMemory() and Dataset::load(fn(string $sql): int => $this->db->execute($sql));

        $this->orm = new ORM(new Factory($dbal), new Schema([
            User::class => [
                Schema::ROLE => User::class,
                Schema::MAPPER => Mapper::class,
                Schema::DATABASE => 'default',
                Schema::TABLE => 'users',
                Schema::PRIMARY_KEY => 'id',
                Schema::COLUMNS => ['id', 'name', 'email', 'age', 'createdAt' => 'created_at'],
                Schema::TYPECAST => ['id' => 'int', 'age' => 'int', 'createdAt' => 'datetime'],
                Schema::SCHEMA => [],
                Schema::RELATIONS => [
                    'posts' => [
                        Relation::TYPE => Relation::HAS_MANY,
                        Relation::TARGET => Post::class,
                        Relation::LOAD => Relation::LOAD_PROMISE,
                        Relation::SCHEMA => [
                            Relation::CASCADE => true,
                            Relation::INNER_KEY => 'id',
                            Relation::OUTER_KEY => 'userId',
                        ],
                    ],
                ],
            ],
            Post::class => [
                Schema::ROLE => Post::class,
                Schema::MAPPER => Mapper::class,
                Schema::DATABASE => 'default',
                Schema::TABLE => 'posts',
                Schema::PRIMARY_KEY => 'id',
                Schema::COLUMNS => ['id', 'userId' => 'user_id', 'title', 'body', 'createdAt' => 'created_at'],
                Schema::TYPECAST => ['id' => 'int', 'userId' => 'int', 'createdAt' => 'datetime'],
                Schema::SCHEMA => [],
                Schema::RELATIONS => [
                    'author' => [
                        Relation::TYPE => Relation::BELONGS_TO,
                        Relation::TARGET => User::class,
                        Relation::LOAD => Relation::LOAD_PROMISE,
                        Relation::SCHEMA => [
                            Relation::CASCADE => true,
                            Relation::NULLABLE => false,
                            Relation::INNER_KEY => 'userId',
                            Relation::OUTER_KEY => 'id',
                        ],
                    ],
                ],
            ],
            Article::class => [
                Schema::ROLE => Article::class,
                Schema::MAPPER => Mapper::class,
                Schema::DATABASE => 'default',
                Schema::TABLE => 'articles',
                Schema::PRIMARY_KEY => 'id',
                Schema::COLUMNS => ['id', 'title'],
                Schema::TYPECAST => ['id' => 'int'],
                Schema::SCHEMA => [],
                Schema::RELATIONS => [
                    'tags' => [
                        Relation::TYPE => Relation::MANY_TO_MANY,
                        Relation::TARGET => Tag::class,
                        Relation::LOAD => Relation::LOAD_PROMISE,
                        Relation::SCHEMA => [
                            Relation::CASCADE => true,
                            Relation::THROUGH_ENTITY => ArticleTag::class,
                            Relation::INNER_KEY => 'id',
                            Relation::OUTER_KEY => 'id',
                            Relation::THROUGH_INNER_KEY => 'articleId',
                            Relation::THROUGH_OUTER_KEY => 'tagId',
                        ],
                    ],
                ],
            ],
            Tag::class => [
                Schema::ROLE => Tag::class,
                Schema::MAPPER => Mapper::class,
                Schema::DATABASE => 'default',
                Schema::TABLE => 'tags',
                Schema::PRIMARY_KEY => 'id',
                Schema::COLUMNS => ['id', 'name'],
                Schema::TYPECAST => ['id' => 'int'],
                Schema::SCHEMA => [],
                Schema::RELATIONS => [],
            ],
            ArticleTag::class => [
                Schema::ROLE => ArticleTag::class,
                Schema::MAPPER => Mapper::class,
                Schema::DATABASE => 'default',
                Schema::TABLE => 'article_tag',
                Schema::PRIMARY_KEY => ['articleId', 'tagId'],
                Schema::COLUMNS => ['articleId' => 'article_id', 'tagId' => 'tag_id'],
                Schema::TYPECAST => ['articleId' => 'int', 'tagId' => 'int'],
                Schema::SCHEMA => [],
                Schema::RELATIONS => [],
            ],
        ]));
        $this->orm->prepareServices();

        $container = new Container();
        $container->bindSingleton(ORMInterface::class, $this->orm);
        $container->bindSingleton(DatabaseManager::class, $dbal);
        $container->bindSingleton(DatabaseProviderInterface::class, $dbal);
        $container->bindSingleton(Transaction::class, TransactionImpl::class);
        Facade::reset();
        Facade::setContainer($container);
    }

    protected function clear(): void
    {
        $this->orm->getHeap()->clean();
    }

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
        return User::findByPK($id);
    }

    protected function users(int $limit): iterable
    {
        return User::query()->orderBy('id')->limit($limit)->fetchAll();
    }

    protected function userRows(int $limit): array
    {
        return User::query()->orderBy('id')->limit($limit)->fetchData();
    }

    protected function posts(int $limit): iterable
    {
        return Post::query()->orderBy('id')->limit($limit)->fetchAll();
    }

    protected function postsWithAuthors(int $limit): iterable
    {
        return Post::query()
            ->load('author', ['method' => Select::SINGLE_QUERY])
            ->orderBy('id')
            ->limit($limit)
            ->fetchAll();
    }

    protected function usersWithPosts(int $maxId): iterable
    {
        return User::query()->load('posts')->where('id', '<=', $maxId)->fetchAll();
    }

    protected function articlesWithTags(int $maxId): iterable
    {
        return Article::query()->load('tags')->where('id', '<=', $maxId)->fetchAll();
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
            self::newUser($i)->saveOrFail();
        }
    }

    protected function insertUsersWithPosts(int $users, int $postsEach): void
    {
        for ($i = 0; $i < $users; ++$i) {
            $user = self::newUser($i);
            for ($j = 0; $j < $postsEach; ++$j) {
                $post = new Post();
                ['title' => $post->title, 'body' => $post->body] = Dataset::newPost($j);
                $post->createdAt = new \DateTimeImmutable(Dataset::DATE);
                $post->author = $user;
                $user->posts[] = $post;
            }
            $user->saveOrFail();
        }
    }

    protected function renameUsers(int $count): void
    {
        foreach ($this->users($count) as $user) {
            $user->name .= ' (edited)';
            $user->saveOrFail();
        }
    }

    protected function deletePosts(int $count): void
    {
        foreach ($this->posts($count) as $post) {
            $post->deleteOrFail();
        }
    }

    private static function newUser(int $i): User
    {
        $user = new User();
        ['name' => $user->name, 'email' => $user->email, 'age' => $user->age] = Dataset::newUser($i);
        $user->createdAt = new \DateTimeImmutable(Dataset::DATE);

        return $user;
    }

    private static function connection(): Config\DriverConfig
    {
        $tcp = static fn(string $class): object => new $class(
            database: Database::name(),
            host: Database::host(),
            port: Database::port(),
            user: Database::user(),
            password: Database::password(),
        );

        return match (Database::driver()) {
            'sqlite' => new Config\SQLiteDriverConfig(new Config\SQLite\MemoryConnectionConfig()),
            'pgsql' => new Config\PostgresDriverConfig($tcp(Config\Postgres\TcpConnectionConfig::class)),
            'mysql' => new Config\MySQLDriverConfig($tcp(Config\MySQL\TcpConnectionConfig::class)),
        };
    }
}
