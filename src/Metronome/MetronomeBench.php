<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Metronome;

use DbInterop\Benchmarks\Dataset;
use DbInterop\Benchmarks\OrmBench;

/**
 * The metronome: the scenarios on {@see Mapper}, pure PHP without a database. Its time shows how fast the runner
 * executes ORM-like PHP code, so the overhead of a real ORM can be set against it instead of against the clock.
 *
 * Frozen: a change to anything in this directory changes every score computed against it, so it needs a new version
 * of the metronome and a rerun of every published release.
 */
final class MetronomeBench extends OrmBench
{
    private Store $store;
    private Mapper $mapper;

    protected function boot(): void
    {
        $this->store = new Store();
        $this->mapper = new Mapper($this->store);
    }

    protected function clear(): void
    {
        $this->mapper->clear();
    }

    protected function rollback(\Closure $callback): void
    {
        $this->store->begin();
        try {
            $callback();
        } finally {
            $this->store->rollback();
        }
    }

    protected function findUser(int $id): object
    {
        return $this->mapper->find('user', $id);
    }

    protected function users(int $limit): iterable
    {
        return $this->mapper->fetch('user', limit: $limit);
    }

    protected function userRows(int $limit): array
    {
        return $this->mapper->arrays('user', $limit);
    }

    protected function posts(int $limit): iterable
    {
        return $this->mapper->fetch('post', limit: $limit);
    }

    protected function postsWithAuthors(int $limit): iterable
    {
        return $this->mapper->fetch('post', limit: $limit, with: ['author']);
    }

    protected function usersWithPosts(int $maxId): iterable
    {
        return $this->mapper->fetch('user', [['id', '<=', $maxId]], with: ['posts']);
    }

    protected function articlesWithTags(int $maxId): iterable
    {
        return $this->mapper->fetch('article', [['id', '<=', $maxId]], with: ['tags']);
    }

    protected function articleTags(object $article): iterable
    {
        return $article->tags;
    }

    protected function authorName(object $post): string
    {
        return $this->mapper->resolve($post, 'author')->name;
    }

    protected function userPosts(object $user): iterable
    {
        return $user->posts;
    }

    protected function insertUsers(int $count): void
    {
        for ($i = 0; $i < $count; ++$i) {
            $this->mapper->persist($this->newUser($i));
        }
        $this->mapper->flush();
    }

    protected function insertUsersWithPosts(int $users, int $postsEach): void
    {
        for ($i = 0; $i < $users; ++$i) {
            $user = $this->newUser($i);
            for ($j = 0; $j < $postsEach; ++$j) {
                $post = new Post();
                ['title' => $post->title, 'body' => $post->body] = Dataset::newPost($j);
                $post->author = $user;
                $user->posts[] = $post;
            }
            $this->mapper->persist($user);
        }
        $this->mapper->flush();
    }

    protected function renameUsers(int $count): void
    {
        foreach ($this->users($count) as $user) {
            $user->name .= ' (edited)';
        }
        $this->mapper->flush();
    }

    protected function deletePosts(int $count): void
    {
        foreach ($this->posts($count) as $post) {
            $this->mapper->remove($post);
        }
        $this->mapper->flush();
    }

    private function newUser(int $i): User
    {
        $user = new User();
        ['name' => $user->name, 'email' => $user->email, 'age' => $user->age] = Dataset::newUser($i);

        return $user;
    }
}
