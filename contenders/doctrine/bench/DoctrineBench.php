<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Doctrine;

use DbInterop\Benchmarks\Database;
use DbInterop\Benchmarks\Dataset;
use DbInterop\Benchmarks\OrmBench;
use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\ORMSetup;
use Symfony\Component\Cache\Adapter\ArrayAdapter;

/**
 * Metadata and DQL parsing are cached in memory, as a production setup caches them; native lazy objects for proxies.
 */
final class DoctrineBench extends OrmBench
{
    private EntityManager $em;

    protected function boot(): void
    {
        $config = ORMSetup::createAttributeMetadataConfig(
            paths: [\dirname(__DIR__) . '/src'],
            cache: new ArrayAdapter(0, false),
        );
        $config->enableNativeLazyObjects(true);

        $connection = DriverManager::getConnection(self::connection(), $config);
        Database::isMemory() and Dataset::load(static fn(string $sql): int|string => $connection->executeStatement($sql));

        $this->em = new EntityManager($connection, $config);
        $this->em->getMetadataFactory()->getAllMetadata();
    }

    protected function clear(): void
    {
        $this->em->clear();
    }

    protected function rollback(\Closure $callback): void
    {
        $connection = $this->em->getConnection();
        $connection->beginTransaction();
        try {
            $callback();
        } finally {
            $connection->rollBack();
        }
    }

    protected function findUser(int $id): object
    {
        return $this->em->find(User::class, $id);
    }

    protected function users(int $limit): iterable
    {
        return $this->em->createQuery('SELECT u FROM ' . User::class . ' u ORDER BY u.id')
            ->setMaxResults($limit)
            ->getResult();
    }

    protected function userRows(int $limit): array
    {
        return $this->em->createQuery('SELECT u FROM ' . User::class . ' u ORDER BY u.id')
            ->setMaxResults($limit)
            ->getArrayResult();
    }

    protected function posts(int $limit): iterable
    {
        return $this->em->createQuery('SELECT p FROM ' . Post::class . ' p ORDER BY p.id')
            ->setMaxResults($limit)
            ->getResult();
    }

    protected function postsWithAuthors(int $limit): iterable
    {
        return $this->em->createQuery('SELECT p, a FROM ' . Post::class . ' p JOIN p.author a ORDER BY p.id')
            ->setMaxResults($limit)
            ->getResult();
    }

    protected function usersWithPosts(int $maxId): iterable
    {
        return $this->em->createQuery('SELECT u, p FROM ' . User::class . ' u JOIN u.posts p WHERE u.id <= :max')
            ->setParameter('max', $maxId)
            ->getResult();
    }

    protected function articlesWithTags(int $maxId): iterable
    {
        return $this->em->createQuery('SELECT a, t FROM ' . Article::class . ' a JOIN a.tags t WHERE a.id <= :max')
            ->setParameter('max', $maxId)
            ->getResult();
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
            $this->em->persist(self::newUser($i));
        }
        $this->em->flush();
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
                $user->posts->add($post);
            }
            $this->em->persist($user);
        }
        $this->em->flush();
    }

    protected function renameUsers(int $count): void
    {
        foreach ($this->users($count) as $user) {
            $user->name .= ' (edited)';
        }
        $this->em->flush();
    }

    protected function deletePosts(int $count): void
    {
        foreach ($this->posts($count) as $post) {
            $this->em->remove($post);
        }
        $this->em->flush();
    }

    private static function newUser(int $i): User
    {
        $user = new User();
        ['name' => $user->name, 'email' => $user->email, 'age' => $user->age] = Dataset::newUser($i);
        $user->createdAt = new \DateTimeImmutable(Dataset::DATE);

        return $user;
    }

    /**
     * @return array<string, mixed>
     */
    private static function connection(): array
    {
        return match (Database::driver()) {
            'sqlite' => ['driver' => 'pdo_sqlite', 'memory' => true],
            'pgsql', 'mysql' => [
                'driver' => 'pdo_' . Database::driver(),
                'host' => Database::host(),
                'port' => Database::port(),
                'dbname' => Database::name(),
                'user' => Database::user(),
                'password' => Database::password(),
            ],
        };
    }
}
