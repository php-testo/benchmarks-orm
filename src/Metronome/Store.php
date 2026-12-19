<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Metronome;

use DbInterop\Benchmarks\Dataset;

/**
 * The rows of {@see Dataset} in PHP arrays, every value a string, as a database driver returns them. Runs the
 * queries the mapper builds, by index where it has one, and journals the writes of a transaction to undo them.
 */
final class Store
{
    /** @var array<string, array<int, array<string, string>>> Rows by table, then by id, in id order. */
    private array $tables = [];

    /** @var array<string, array<string, array<int, list<int>>>> Row ids by table, column and value. */
    private array $indexes = [];

    /** @var array<string, int> */
    private array $sequences = [];

    /** @var list<array{string, string, int, ?array<string, string>}>|null Undo entries, null outside a transaction. */
    private ?array $journal = null;

    public function __construct()
    {
        for ($id = 1; $id <= Dataset::USERS; ++$id) {
            $this->load('users', ['name' => "User {$id}", 'email' => "user{$id}@example.com", 'age' => 18 + $id % 50]);
            for ($i = 1; $i <= Dataset::POSTS_PER_USER; ++$i) {
                $this->load('posts', ['user_id' => $id, 'title' => "Post {$i} of user {$id}", 'body' => \str_repeat('Lorem ipsum ', 20)]);
            }
        }
        for ($id = 1; $id <= Dataset::TAGS; ++$id) {
            $this->load('tags', ['name' => "Tag {$id}"]);
        }
        for ($id = 1; $id <= Dataset::ARTICLES; ++$id) {
            $this->load('articles', ['title' => "Article {$id}"]);
            for ($k = 0; $k < Dataset::TAGS_PER_ARTICLE; ++$k) {
                $this->load('article_tag', ['article_id' => $id, 'tag_id' => ($id - 1 + $k * Dataset::TAG_STEP) % Dataset::TAGS + 1]);
            }
        }
        $this->indexes = ['posts' => ['user_id' => []], 'article_tag' => ['article_id' => []]];
        foreach ($this->indexes as $table => $columns) {
            foreach (\array_keys($columns) as $column) {
                foreach ($this->tables[$table] as $id => $row) {
                    $this->indexes[$table][$column][(int) $row[$column]][] = $id;
                }
            }
        }
    }

    /**
     * @return list<array<string, string>>
     */
    public function select(Query $query): array
    {
        $rows = [];
        foreach ($this->candidates($query) as $id) {
            $row = $this->tables[$query->table][$id] ?? null;
            if ($row === null || !$this->matches($row, $query->where)) {
                continue;
            }
            foreach ($query->joins as [$table, $column, $prefix]) {
                foreach ($this->tables[$table][(int) $row[$column]] as $name => $value) {
                    $row[$prefix . $name] = $value;
                }
            }
            $rows[] = $row;
            if (\count($rows) === $query->limit) {
                break;
            }
        }

        return $rows;
    }

    /**
     * @param array<string, string> $values
     */
    public function insert(string $table, array $values): int
    {
        $id = ++$this->sequences[$table];
        $this->tables[$table][$id] = ['id' => (string) $id, ...$values];
        foreach ($this->indexes[$table] ?? [] as $column => $index) {
            $this->indexes[$table][$column][(int) $values[$column]][] = $id;
        }
        $this->journal === null or $this->journal[] = ['insert', $table, $id, null];

        return $id;
    }

    /**
     * @param array<string, string> $values
     */
    public function update(string $table, int $id, array $values): void
    {
        $this->journal === null or $this->journal[] = ['update', $table, $id, $this->tables[$table][$id]];
        foreach ($values as $column => $value) {
            $this->tables[$table][$id][$column] = $value;
        }
    }

    public function delete(string $table, int $id): void
    {
        $this->journal === null or $this->journal[] = ['delete', $table, $id, $this->tables[$table][$id]];
        unset($this->tables[$table][$id]);
    }

    public function begin(): void
    {
        $this->journal = [];
    }

    public function rollback(): void
    {
        foreach (\array_reverse($this->journal ?? []) as [$operation, $table, $id, $row]) {
            match ($operation) {
                'insert' => $this->undoInsert($table, $id),
                'update', 'delete' => $this->tables[$table][$id] = $row,
            };
        }
        $this->journal = null;
    }

    /**
     * @param array<string, int|string> $values
     */
    private function load(string $table, array $values): void
    {
        $id = ($this->sequences[$table] ?? 0) + 1;
        $this->sequences[$table] = $id;
        $this->tables[$table][$id] = ['id' => (string) $id, ...\array_map(\strval(...), $values)];
    }

    private function undoInsert(string $table, int $id): void
    {
        foreach ($this->indexes[$table] ?? [] as $column => $index) {
            $value = (int) $this->tables[$table][$id][$column];
            \array_pop($this->indexes[$table][$column][$value]);
        }
        unset($this->tables[$table][$id]);
        --$this->sequences[$table];
    }

    /**
     * The ids to check in ascending order, narrowed by the first condition an index or the primary key can answer.
     * A row put back by a rollback lands at the end of its table, so the order comes from the ids, not the table.
     *
     * @return iterable<int>
     */
    private function candidates(Query $query): iterable
    {
        $last = $this->sequences[$query->table];
        foreach ($query->where as [$column, $operator, $value]) {
            if ($column === 'id' && $operator === '=') {
                yield $value;
                return;
            }
            if ($column === 'id' && $operator === '<=') {
                $last = \min($last, $value);
                break;
            }
            if (isset($this->indexes[$query->table][$column])) {
                $index = $this->indexes[$query->table][$column];
                $ids = match ($operator) {
                    '=' => $index[$value] ?? [],
                    'IN' => \array_merge(...\array_map(static fn(int $v): array => $index[$v] ?? [], $value)),
                    '<=' => \array_merge(...\array_map(static fn(int $v): array => $index[$v] ?? [], \range(1, $value))),
                };
                \sort($ids);
                yield from $ids;
                return;
            }
        }

        for ($id = 1; $id <= $last; ++$id) {
            yield $id;
        }
    }

    /**
     * @param array<string, string> $row
     * @param list<array{string, string, mixed}> $where
     */
    private function matches(array $row, array $where): bool
    {
        foreach ($where as [$column, $operator, $value]) {
            $actual = (int) $row[$column];
            $ok = match ($operator) {
                '=' => $actual === $value,
                '<=' => $actual <= $value,
                'IN' => \in_array($actual, $value, true),
            };
            if (!$ok) {
                return false;
            }
        }

        return true;
    }
}
