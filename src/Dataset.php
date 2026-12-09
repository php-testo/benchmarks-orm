<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks;

/**
 * The same schema and rows for every contender: 1000 users with 10 posts each, and 1000 articles with 3 of 50 tags
 * each.
 *
 * Ids follow insertion order, so post `n` belongs to user `ceil(n / 10)`: the first 100 posts reference 10 users.
 * Article `n` has the tags `n`, `n + 16` and `n + 32` modulo 50: the first 100 articles share all 50 tags, each tag
 * by 6 articles. The articles and tags live apart from users and posts, so their relations cost the other scenarios
 * nothing.
 */
final class Dataset
{
    public const USERS = 1000;
    public const POSTS_PER_USER = 10;
    public const ARTICLES = 1000;
    public const TAGS = 50;
    public const TAG_STEP = 16;
    public const TAGS_PER_ARTICLE = 3;
    public const DATE = '2026-01-01 12:00:00';
    public const DROP = [
        'DROP TABLE IF EXISTS article_tag',
        'DROP TABLE IF EXISTS articles',
        'DROP TABLE IF EXISTS tags',
        'DROP TABLE IF EXISTS posts',
        'DROP TABLE IF EXISTS users',
    ];

    /**
     * Creates the tables and fills them.
     *
     * @param \Closure(string): mixed $execute Runs one SQL statement on the contender's own connection.
     */
    public static function load(\Closure $execute, ?string $driver = null): void
    {
        foreach (self::schema($driver ?? Database::driver()) as $sql) {
            $execute($sql);
        }

        $date = self::DATE;
        foreach (\array_chunk(\range(1, self::USERS), 100) as $ids) {
            $execute('INSERT INTO users (name, email, age, created_at) VALUES ' . \implode(', ', \array_map(
                static fn(int $id): string => \sprintf("('User %d', 'user%d@example.com', %d, '%s')", $id, $id, 18 + $id % 50, $date),
                $ids,
            )));

            $posts = [];
            foreach ($ids as $id) {
                for ($i = 1; $i <= self::POSTS_PER_USER; ++$i) {
                    $posts[] = \sprintf("(%d, 'Post %d of user %d', '%s', '%s')", $id, $i, $id, \str_repeat('Lorem ipsum ', 20), $date);
                }
            }
            $execute('INSERT INTO posts (user_id, title, body, created_at) VALUES ' . \implode(', ', $posts));
        }

        $execute('INSERT INTO tags (name) VALUES ' . \implode(', ', \array_map(
            static fn(int $id): string => "('Tag {$id}')",
            \range(1, self::TAGS),
        )));
        foreach (\array_chunk(\range(1, self::ARTICLES), 500) as $ids) {
            $execute('INSERT INTO articles (title) VALUES ' . \implode(', ', \array_map(
                static fn(int $id): string => "('Article {$id}')",
                $ids,
            )));
            $links = [];
            foreach ($ids as $id) {
                foreach (self::articleTags($id) as $tag) {
                    $links[] = "({$id}, {$tag})";
                }
            }
            $execute('INSERT INTO article_tag (article_id, tag_id) VALUES ' . \implode(', ', $links));
        }
    }

    /**
     * Field values of the `$i`-th user a write scenario creates.
     *
     * @return array{name: string, email: string, age: int}
     */
    public static function newUser(int $i): array
    {
        return ['name' => "New user {$i}", 'email' => "new{$i}@example.com", 'age' => 30];
    }

    /**
     * Field values of the `$j`-th post a write scenario creates.
     *
     * @return array{title: string, body: string}
     */
    public static function newPost(int $j): array
    {
        return ['title' => "New post {$j}", 'body' => \str_repeat('Lorem ipsum ', 20)];
    }

    /**
     * The tag ids of article `$id`.
     *
     * @return list<int>
     */
    private static function articleTags(int $id): array
    {
        $tags = [];
        for ($k = 0; $k < self::TAGS_PER_ARTICLE; ++$k) {
            $tags[] = ($id - 1 + $k * self::TAG_STEP) % self::TAGS + 1;
        }

        return $tags;
    }

    /**
     * @return list<non-empty-string>
     */
    private static function schema(string $driver): array
    {
        return match ($driver) {
            'sqlite' => [
                'CREATE TABLE users (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    name VARCHAR(255) NOT NULL,
                    email VARCHAR(255) NOT NULL,
                    age INTEGER NOT NULL,
                    created_at DATETIME NOT NULL
                )',
                'CREATE TABLE posts (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    user_id INTEGER NOT NULL REFERENCES users (id),
                    title VARCHAR(255) NOT NULL,
                    body TEXT NOT NULL,
                    created_at DATETIME NOT NULL
                )',
                'CREATE INDEX posts_user_id ON posts (user_id)',
                'CREATE TABLE tags (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    name VARCHAR(255) NOT NULL
                )',
                'CREATE TABLE articles (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    title VARCHAR(255) NOT NULL
                )',
                'CREATE TABLE article_tag (
                    article_id INTEGER NOT NULL REFERENCES articles (id),
                    tag_id INTEGER NOT NULL REFERENCES tags (id),
                    PRIMARY KEY (article_id, tag_id)
                )',
                'CREATE INDEX article_tag_tag_id ON article_tag (tag_id)',
            ],
            'pgsql' => [
                'CREATE TABLE users (
                    id SERIAL PRIMARY KEY,
                    name VARCHAR(255) NOT NULL,
                    email VARCHAR(255) NOT NULL,
                    age INTEGER NOT NULL,
                    created_at TIMESTAMP(0) NOT NULL
                )',
                'CREATE TABLE posts (
                    id SERIAL PRIMARY KEY,
                    user_id INTEGER NOT NULL REFERENCES users (id),
                    title VARCHAR(255) NOT NULL,
                    body TEXT NOT NULL,
                    created_at TIMESTAMP(0) NOT NULL
                )',
                'CREATE INDEX posts_user_id ON posts (user_id)',
                'CREATE TABLE tags (
                    id SERIAL PRIMARY KEY,
                    name VARCHAR(255) NOT NULL
                )',
                'CREATE TABLE articles (
                    id SERIAL PRIMARY KEY,
                    title VARCHAR(255) NOT NULL
                )',
                'CREATE TABLE article_tag (
                    article_id INTEGER NOT NULL REFERENCES articles (id),
                    tag_id INTEGER NOT NULL REFERENCES tags (id),
                    PRIMARY KEY (article_id, tag_id)
                )',
                'CREATE INDEX article_tag_tag_id ON article_tag (tag_id)',
            ],
            'mysql' => [
                'CREATE TABLE users (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(255) NOT NULL,
                    email VARCHAR(255) NOT NULL,
                    age INT NOT NULL,
                    created_at DATETIME NOT NULL
                ) ENGINE=InnoDB',
                'CREATE TABLE posts (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    user_id INT NOT NULL,
                    title VARCHAR(255) NOT NULL,
                    body TEXT NOT NULL,
                    created_at DATETIME NOT NULL,
                    INDEX posts_user_id (user_id),
                    FOREIGN KEY (user_id) REFERENCES users (id)
                ) ENGINE=InnoDB',
                'CREATE TABLE tags (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(255) NOT NULL
                ) ENGINE=InnoDB',
                'CREATE TABLE articles (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    title VARCHAR(255) NOT NULL
                ) ENGINE=InnoDB',
                'CREATE TABLE article_tag (
                    article_id INT NOT NULL,
                    tag_id INT NOT NULL,
                    PRIMARY KEY (article_id, tag_id),
                    INDEX article_tag_tag_id (tag_id),
                    FOREIGN KEY (article_id) REFERENCES articles (id),
                    FOREIGN KEY (tag_id) REFERENCES tags (id)
                ) ENGINE=InnoDB',
            ],
        };
    }
}
