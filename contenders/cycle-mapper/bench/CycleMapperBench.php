<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\CycleMapper;

use Cycle\Database\Config;
use Cycle\Database\DatabaseInterface;
use Cycle\Database\DatabaseManager;
use Cycle\ORM\EntityManager;
use Cycle\ORM\Factory;
use Cycle\ORM\ORM;
use Cycle\ORM\PromiseMapper\PromiseMapper;
use Cycle\ORM\Reference\Promise;
use Cycle\ORM\Relation;
use Cycle\ORM\Schema;
use Cycle\ORM\Select;
use DbInterop\Benchmarks\Database;
use DbInterop\Benchmarks\Dataset;
use DbInterop\Benchmarks\OrmBench;

final class CycleMapperBench extends OrmBench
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
                Schema::ROLE => 'user',
                Schema::MAPPER => PromiseMapper::class,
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
                Schema::ROLE => 'post',
                Schema::MAPPER => PromiseMapper::class,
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
                Schema::ROLE => 'article',
                Schema::MAPPER => PromiseMapper::class,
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
                Schema::ROLE => 'tag',
                Schema::MAPPER => PromiseMapper::class,
                Schema::DATABASE => 'default',
                Schema::TABLE => 'tags',
                Schema::PRIMARY_KEY => 'id',
                Schema::COLUMNS => ['id', 'name'],
                Schema::TYPECAST => ['id' => 'int'],
                Schema::SCHEMA => [],
                Schema::RELATIONS => [],
            ],
            ArticleTag::class => [
                Schema::ROLE => 'articleTag',
                Schema::MAPPER => PromiseMapper::class,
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
        return $this->orm->getRepository(User::class)->findByPK($id);
    }

    protected function users(int $limit): iterable
    {
        return $this->orm->getRepository(User::class)->select()->orderBy('id')->limit($limit)->fetchAll();
    }

    protected function userRows(int $limit): array
    {
        return $this->orm->getRepository(User::class)->select()->orderBy('id')->limit($limit)->fetchData();
    }

    protected function posts(int $limit): iterable
    {
        return $this->orm->getRepository(Post::class)->select()->orderBy('id')->limit($limit)->fetchAll();
    }

    protected function postsWithAuthors(int $limit): iterable
    {
        return $this->orm->getRepository(Post::class)->select()
            ->load('author', ['method' => Select::SINGLE_QUERY])
            ->orderBy('id')
            ->limit($limit)
            ->fetchAll();
    }

    protected function usersWithPosts(int $maxId): iterable
    {
        return $this->orm->getRepository(User::class)->select()
            ->load('posts')
            ->where('id', '<=', $maxId)
            ->fetchAll();
    }

    protected function articlesWithTags(int $maxId): iterable
    {
        return $this->orm->getRepository(Article::class)->select()
            ->load('tags')
            ->where('id', '<=', $maxId)
            ->fetchAll();
    }

    protected function articleTags(object $article): iterable
    {
        return $article->tags;
    }

    /**
     * A lazy author is a promise: `fetch()` loads it, or takes it from the heap.
     */
    protected function authorName(object $post): string
    {
        $author = $post->author;

        return ($author instanceof Promise ? $author->fetch() : $author)->name;
    }

    protected function userPosts(object $user): iterable
    {
        return $user->posts;
    }

    protected function insertUsers(int $count): void
    {
        $em = new EntityManager($this->orm);
        for ($i = 0; $i < $count; ++$i) {
            $em->persist(self::newUser($i));
        }
        $em->run();
    }

    protected function insertUsersWithPosts(int $users, int $postsEach): void
    {
        $em = new EntityManager($this->orm);
        for ($i = 0; $i < $users; ++$i) {
            $user = self::newUser($i);
            for ($j = 0; $j < $postsEach; ++$j) {
                $post = new Post();
                ['title' => $post->title, 'body' => $post->body] = Dataset::newPost($j);
                $post->createdAt = new \DateTimeImmutable(Dataset::DATE);
                $post->author = $user;
                $user->posts[] = $post;
            }
            $em->persist($user);
        }
        $em->run();
    }

    protected function renameUsers(int $count): void
    {
        $em = new EntityManager($this->orm);
        foreach ($this->users($count) as $user) {
            $user->name .= ' (edited)';
            $em->persist($user);
        }
        $em->run();
    }

    protected function deletePosts(int $count): void
    {
        $em = new EntityManager($this->orm);
        foreach ($this->posts($count) as $post) {
            $em->delete($post);
        }
        $em->run();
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
