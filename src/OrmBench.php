<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks;

use PhpBench\Attributes as Bench;

/**
 * The scenarios every contender runs. A contender implements the operations; the subjects here stay the same,
 * so the results line up by subject name.
 *
 * Reads start from an empty identity map unless the scenario says otherwise. Writes run inside a transaction that
 * is rolled back, so the dataset never drifts.
 */
#[Bench\BeforeMethods('setUp')]
#[Bench\Warmup(1)]
#[Bench\Iterations(10)]
#[Bench\OutputTimeUnit('microseconds', precision: 1)]
abstract class OrmBench
{
    #[Bench\Revs(1000)]
    public function benchFindByPk(): void
    {
        $this->clear();
        $this->findUser(500);
    }

    #[Bench\Revs(500)]
    public function benchList10(): void
    {
        $this->clear();
        $this->users(10);
    }

    #[Bench\Revs(100)]
    public function benchList100(): void
    {
        $this->clear();
        $this->users(100);
    }

    #[Bench\Revs(10)]
    public function benchList1000(): void
    {
        $this->clear();
        $this->users(1000);
    }

    /**
     * The same 100 rows again while the entities are still in the identity map, for the ORMs that have one.
     */
    #[Bench\Revs(100)]
    public function benchRefetch100(): void
    {
        $this->users(100);
    }

    /**
     * 100 rows through the ORM query layer without entities.
     */
    #[Bench\Revs(100)]
    public function benchArrays100(): void
    {
        $this->userRows(100);
    }

    /**
     * 100 posts with their authors loaded eagerly: 10 distinct users.
     */
    #[Bench\Revs(50)]
    public function benchEagerBelongsTo(): void
    {
        $this->clear();
        foreach ($this->postsWithAuthors(100) as $post) {
            $this->authorName($post);
        }
    }

    /**
     * 20 users with all their posts loaded eagerly: 200 posts.
     */
    #[Bench\Revs(50)]
    public function benchEagerHasMany(): void
    {
        $this->clear();
        $this->usersWithPosts(20);
    }

    /**
     * 100 articles with their tags loaded eagerly: 300 links to 50 distinct tags, each tag shared by 6 articles.
     */
    #[Bench\Revs(50)]
    public function benchEagerManyToMany(): void
    {
        $this->clear();
        foreach ($this->articlesWithTags(100) as $article) {
            foreach ($this->articleTags($article) as $tag) {
                $tag->name;
            }
        }
    }

    /**
     * 100 posts, then each author through a lazy reference: 10 distinct users loaded on demand.
     */
    #[Bench\Revs(50)]
    public function benchLazyBelongsTo(): void
    {
        $this->clear();
        foreach ($this->posts(100) as $post) {
            $this->authorName($post);
        }
    }

    /**
     * Every post at once, 10 000 entities: compare `mem_peak` here.
     */
    #[Bench\Revs(1)]
    #[Bench\Iterations(5)]
    public function benchAllPosts(): void
    {
        $this->clear();
        $this->posts(Dataset::USERS * Dataset::POSTS_PER_USER);
    }

    #[Bench\Revs(20)]
    public function benchInsert(): void
    {
        $this->clear();
        $this->rollback(fn() => $this->insertUsers(100));
    }

    /**
     * 20 users with 5 posts each, saved together.
     */
    #[Bench\Revs(20)]
    public function benchInsertGraph(): void
    {
        $this->clear();
        $this->rollback(fn() => $this->insertUsersWithPosts(20, 5));
    }

    /**
     * Load 100 users, change a field of each and save them: 100 UPDATE statements.
     */
    #[Bench\Revs(20)]
    public function benchUpdate(): void
    {
        $this->clear();
        $this->rollback(fn() => $this->renameUsers(100));
    }

    /**
     * Load 100 posts and delete them one by one.
     */
    #[Bench\Revs(20)]
    public function benchDelete(): void
    {
        $this->clear();
        $this->rollback(fn() => $this->deletePosts(100));
    }

    /**
     * What each scenario produced, for `bin/verify` to compare with the PDO baseline: every contender must do the
     * same work.
     *
     * @return array<string, scalar>
     */
    public function verify(): array
    {
        $this->setUp();
        $count = static fn(iterable $items): int => \is_array($items) ? \count($items) : \iterator_count($items);
        $names = fn(iterable $posts): int => \count(\array_unique(\array_map(
            $this->authorName(...),
            \is_array($posts) ? $posts : \iterator_to_array($posts, false),
        )));
        $all = Dataset::USERS * Dataset::POSTS_PER_USER * 2;
        $facts = [];

        $this->clear();
        $facts['findByPk name'] = $this->findUser(500)->name ?? '?';
        $this->clear();
        $facts['list 100'] = $count($this->users(100));
        $facts['arrays 100'] = \count($this->userRows(100));
        $this->clear();
        $facts['eager belongsTo authors'] = $names($this->postsWithAuthors(100));
        $this->clear();
        $users = $this->usersWithPosts(20);
        $facts['eager hasMany users'] = $count($users);
        $facts['eager hasMany posts'] = \array_sum(\array_map(
            fn(object $user): int => $count($this->userPosts($user)),
            \is_array($users) ? $users : \iterator_to_array($users, false),
        ));
        $this->clear();
        $articles = $this->articlesWithTags(100);
        $links = [];
        foreach ($articles as $article) {
            foreach ($this->articleTags($article) as $tag) {
                $links[] = "{$article->id}:{$tag->id}:{$tag->name}";
            }
        }
        \sort($links);
        $facts['eager manyToMany articles'] = $count($articles);
        $facts['eager manyToMany links'] = \count($links);
        $facts['eager manyToMany tags'] = \count(\array_unique(\array_map(
            static fn(string $link): string => \explode(':', $link)[1],
            $links,
        )));
        $facts['eager manyToMany hash'] = \md5(\implode(',', $links));
        $this->clear();
        $facts['lazy belongsTo authors'] = $names($this->posts(100));
        $this->clear();
        $facts['all posts'] = $count($this->posts($all));

        $this->clear();
        $this->rollback(function () use (&$facts, $count, $all): void {
            $this->insertUsers(100);
            $this->clear();
            $facts['users after insert'] = $count($this->users($all));
        });
        $this->clear();
        $this->rollback(function () use (&$facts, $count, $all): void {
            $this->insertUsersWithPosts(20, 5);
            $this->clear();
            $facts['users after graph'] = $count($this->users($all));
            $facts['posts after graph'] = $count($this->posts($all));
        });
        $this->clear();
        $this->rollback(function () use (&$facts): void {
            $this->renameUsers(100);
            $this->clear();
            $facts['renamed users'] = \count(\array_filter(
                \is_array($users = $this->users(1000)) ? $users : \iterator_to_array($users, false),
                static fn(object $user): bool => \str_ends_with($user->name, ' (edited)'),
            ));
        });
        $this->clear();
        $this->rollback(function () use (&$facts, $count, $all): void {
            $this->deletePosts(100);
            $this->clear();
            $facts['posts after delete'] = $count($this->posts($all));
        });
        $this->clear();
        $facts['users after rollbacks'] = $count($this->users($all));
        $facts['posts after rollbacks'] = $count($this->posts($all));

        return $facts;
    }

    public function setUp(): void
    {
        $this->boot();
    }

    /**
     * Connects; with an in-memory SQLite, also fills the database through the contender's connection.
     */
    abstract protected function boot(): void;

    /**
     * Forgets every loaded entity: the identity map, the unit of work.
     */
    abstract protected function clear(): void;

    /**
     * Runs the callback in a transaction and rolls it back.
     */
    abstract protected function rollback(\Closure $callback): void;

    abstract protected function findUser(int $id): object;

    /**
     * The first users by id.
     */
    abstract protected function users(int $limit): iterable;

    /**
     * The first users by id, as arrays.
     */
    abstract protected function userRows(int $limit): array;

    /**
     * The first posts by id, relations not loaded.
     */
    abstract protected function posts(int $limit): iterable;

    /**
     * The first posts by id with their authors.
     */
    abstract protected function postsWithAuthors(int $limit): iterable;

    /**
     * The users with an id up to `$maxId` with all their posts.
     */
    abstract protected function usersWithPosts(int $maxId): iterable;

    /**
     * The articles with an id up to `$maxId` with all their tags.
     */
    abstract protected function articlesWithTags(int $maxId): iterable;

    /**
     * The tags of an article loaded by {@see articlesWithTags()}.
     */
    abstract protected function articleTags(object $article): iterable;

    abstract protected function authorName(object $post): string;

    /**
     * The posts of a user loaded by {@see usersWithPosts()}.
     */
    abstract protected function userPosts(object $user): iterable;

    abstract protected function insertUsers(int $count): void;

    abstract protected function insertUsersWithPosts(int $users, int $postsEach): void;

    abstract protected function renameUsers(int $count): void;

    abstract protected function deletePosts(int $count): void;
}
