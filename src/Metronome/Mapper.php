<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Metronome;

/**
 * A small data mapper doing the PHP work of an ORM: compiling queries, casting row values onto entities, keeping an
 * identity map and a snapshot of each entity, loading relations, and turning changes into statements in a unit of
 * work. The statements run on a {@see Store} in PHP arrays, so no database takes part.
 */
final class Mapper
{
    /** Roles in the order a flush inserts them: a parent before the rows that reference it. */
    private const SCHEMA = [
        'user' => [
            'class' => User::class,
            'table' => 'users',
            'columns' => ['id' => 'int', 'name' => 'string', 'email' => 'string', 'age' => 'int'],
            'relations' => [
                'posts' => ['type' => 'hasMany', 'target' => 'post', 'column' => 'user_id', 'inverse' => 'author', 'cascade' => true],
            ],
        ],
        'post' => [
            'class' => Post::class,
            'table' => 'posts',
            'columns' => ['id' => 'int', 'title' => 'string', 'body' => 'string'],
            'relations' => [
                'author' => ['type' => 'belongsTo', 'target' => 'user', 'column' => 'user_id'],
            ],
        ],
        'tag' => [
            'class' => Tag::class,
            'table' => 'tags',
            'columns' => ['id' => 'int', 'name' => 'string'],
            'relations' => [],
        ],
        'article' => [
            'class' => Article::class,
            'table' => 'articles',
            'columns' => ['id' => 'int', 'title' => 'string'],
            'relations' => [
                'tags' => ['type' => 'manyToMany', 'target' => 'tag', 'pivot' => 'article_tag', 'column' => 'article_id', 'targetColumn' => 'tag_id'],
            ],
        ],
    ];

    /** @var array<string, array<int, object>> Entities by role and id. */
    private array $identity = [];

    /** @var array<int, array{string, object, array<string, int|string|null>}> Role, entity and its stored values, by object id. */
    private array $states = [];

    /** @var array<string, object> */
    private array $prototypes = [];

    /** @var array<string, string> SQL by the shape of the statement. */
    private array $compiled = [];

    /** @var array<int, object> */
    private array $persisted = [];

    /** @var array<int, object> */
    private array $removed = [];

    public function __construct(
        private readonly Store $store,
    ) {}

    /**
     * @param list<array{string, string, mixed}> $where
     * @param list<string> $with Relations to load eagerly.
     * @return list<object>
     */
    public function fetch(string $role, array $where = [], ?int $limit = null, array $with = []): array
    {
        $meta = self::SCHEMA[$role];
        $query = $this->query($role, $where, $limit);
        $joined = [];
        foreach ($with as $relation) {
            $definition = $meta['relations'][$relation];
            if ($definition['type'] === 'belongsTo') {
                $query->joins[] = [self::SCHEMA[$definition['target']]['table'], $definition['column'], "{$relation}_"];
                $joined[$relation] = $definition['target'];
            }
        }

        $entities = [];
        foreach ($this->run($query) as $row) {
            $entity = $this->hydrate($role, $row);
            foreach ($joined as $relation => $target) {
                $entity->{$relation} = $this->hydrate($target, $row, "{$relation}_");
            }
            $entities[] = $entity;
        }

        foreach ($with as $relation) {
            match ($meta['relations'][$relation]['type']) {
                'belongsTo' => null,
                'hasMany' => $this->loadHasMany($entities, $meta['relations'][$relation], $relation),
                'manyToMany' => $this->loadManyToMany($entities, $meta['relations'][$relation], $relation),
            };
        }

        return $entities;
    }

    /**
     * The rows as the query layer returns them, without entities.
     *
     * @return list<array<string, int|string>>
     */
    public function arrays(string $role, ?int $limit = null): array
    {
        $columns = self::SCHEMA[$role]['columns'];
        $result = [];
        foreach ($this->run($this->query($role, [], $limit)) as $row) {
            $item = [];
            foreach ($columns as $column => $type) {
                $item[$column] = $this->cast($type, $row[$column]);
            }
            $result[] = $item;
        }

        return $result;
    }

    public function find(string $role, int $id): ?object
    {
        return $this->identity[$role][$id] ?? $this->fetch($role, [['id', '=', $id]], 1)[0] ?? null;
    }

    /**
     * Loads the target of a to-one relation on first access.
     */
    public function resolve(object $entity, string $relation): object
    {
        $value = $entity->{$relation};
        if ($value instanceof Reference) {
            $value = $entity->{$relation} = $this->find($value->role, $value->id);
        }

        return $value;
    }

    public function persist(object $entity): void
    {
        $this->persisted[\spl_object_id($entity)] = $entity;
        foreach (self::SCHEMA[$this->role($entity)]['relations'] as $relation => $definition) {
            if (($definition['cascade'] ?? false) === true) {
                foreach ($entity->{$relation} as $child) {
                    $this->persist($child);
                }
            }
        }
    }

    public function remove(object $entity): void
    {
        $this->removed[\spl_object_id($entity)] = $entity;
    }

    /**
     * Writes new entities in the order of {@see SCHEMA}, then the changed fields of every loaded one, then removals.
     */
    public function flush(): void
    {
        $pending = $this->persisted;
        foreach (\array_keys(self::SCHEMA) as $role) {
            foreach ($pending as $key => $entity) {
                if ($this->role($entity) === $role && !isset($this->states[$key])) {
                    $this->insert($role, $entity);
                    unset($pending[$key]);
                }
            }
        }

        foreach ($this->states as $key => [$role, $entity, $stored]) {
            if (isset($this->removed[$key])) {
                continue;
            }
            $changes = \array_diff_assoc($this->extract($role, $entity), $stored);
            if ($changes !== []) {
                $this->compile("update:{$role}:" . \implode(',', \array_keys($changes)), static fn(): string => \sprintf(
                    'UPDATE %s SET %s WHERE id = ?',
                    self::SCHEMA[$role]['table'],
                    \implode(', ', \array_map(static fn(string $column): string => "{$column} = ?", \array_keys($changes))),
                ));
                $this->store->update(self::SCHEMA[$role]['table'], $entity->id, \array_map(\strval(...), $changes));
                $this->states[$key][2] = [...$stored, ...$changes];
            }
        }

        foreach ($this->removed as $key => $entity) {
            $role = $this->role($entity);
            $this->compile("delete:{$role}", static fn(): string => 'DELETE FROM ' . self::SCHEMA[$role]['table'] . ' WHERE id = ?');
            $this->store->delete(self::SCHEMA[$role]['table'], $entity->id);
            unset($this->identity[$role][$entity->id], $this->states[$key]);
        }

        $this->persisted = [];
        $this->removed = [];
    }

    public function clear(): void
    {
        $this->identity = [];
        $this->states = [];
        $this->persisted = [];
        $this->removed = [];
    }

    /**
     * @param array<string, string> $row
     */
    private function hydrate(string $role, array $row, string $prefix = ''): object
    {
        $id = (int) $row["{$prefix}id"];
        if (isset($this->identity[$role][$id])) {
            return $this->identity[$role][$id];
        }

        $meta = self::SCHEMA[$role];
        $entity = clone ($this->prototypes[$role] ??= (new \ReflectionClass($meta['class']))->newInstanceWithoutConstructor());
        $stored = [];
        foreach ($meta['columns'] as $column => $type) {
            $stored[$column] = $entity->{$column} = $this->cast($type, $row["{$prefix}{$column}"]);
        }
        foreach ($meta['relations'] as $relation => $definition) {
            if ($definition['type'] === 'belongsTo') {
                $key = (int) $row["{$prefix}{$definition['column']}"];
                $stored[$definition['column']] = $key;
                $entity->{$relation} = $this->identity[$definition['target']][$key] ?? new Reference($definition['target'], $key);
            }
        }

        $this->identity[$role][$id] = $entity;
        $this->states[\spl_object_id($entity)] = [$role, $entity, $stored];

        return $entity;
    }

    private function cast(string $type, ?string $value): int|string|null
    {
        return match (true) {
            $value === null => null,
            $type === 'int' => (int) $value,
            default => $value,
        };
    }

    /**
     * The values of an entity as they would be stored: its columns and the keys of its to-one relations.
     *
     * @return array<string, int|string|null>
     */
    private function extract(string $role, object $entity): array
    {
        $values = [];
        foreach (self::SCHEMA[$role]['columns'] as $column => $type) {
            $values[$column] = $entity->{$column};
        }
        foreach (self::SCHEMA[$role]['relations'] as $relation => $definition) {
            if ($definition['type'] === 'belongsTo') {
                $target = $entity->{$relation};
                $values[$definition['column']] = $target?->id;
            }
        }

        return $values;
    }

    private function insert(string $role, object $entity): void
    {
        $values = $this->extract($role, $entity);
        unset($values['id']);
        $table = self::SCHEMA[$role]['table'];
        $this->compile("insert:{$role}", static fn(): string => \sprintf(
            'INSERT INTO %s (%s) VALUES (%s)',
            $table,
            \implode(', ', \array_keys($values)),
            \implode(', ', \array_fill(0, \count($values), '?')),
        ));
        $entity->id = $this->store->insert($table, \array_map(\strval(...), $values));
        $values['id'] = $entity->id;
        $this->identity[$role][$entity->id] = $entity;
        $this->states[\spl_object_id($entity)] = [$role, $entity, $values];
    }

    /**
     * @param list<object> $parents
     * @param array<string, mixed> $definition
     */
    private function loadHasMany(array $parents, array $definition, string $relation): void
    {
        if ($parents === []) {
            return;
        }
        $byId = [];
        foreach ($parents as $parent) {
            $byId[$parent->id] = $parent;
            $parent->{$relation} = [];
        }
        $query = $this->query($definition['target'], [[$definition['column'], 'IN', \array_keys($byId)]]);
        foreach ($this->run($query) as $row) {
            $child = $this->hydrate($definition['target'], $row);
            $parent = $byId[(int) $row[$definition['column']]];
            $child->{$definition['inverse']} = $parent;
            $parent->{$relation}[] = $child;
        }
    }

    /**
     * @param list<object> $owners
     * @param array<string, mixed> $definition
     */
    private function loadManyToMany(array $owners, array $definition, string $relation): void
    {
        if ($owners === []) {
            return;
        }
        $byId = [];
        foreach ($owners as $owner) {
            $byId[$owner->id] = $owner;
            $owner->{$relation} = [];
        }
        $pivot = new Query($definition['pivot']);
        $pivot->where[] = [$definition['column'], 'IN', \array_keys($byId)];
        $links = [];
        foreach ($this->run($pivot) as $row) {
            $links[] = [(int) $row[$definition['column']], (int) $row[$definition['targetColumn']]];
        }

        $targets = [];
        $missing = [];
        foreach ($links as [, $targetId]) {
            if (isset($this->identity[$definition['target']][$targetId])) {
                $targets[$targetId] = $this->identity[$definition['target']][$targetId];
            } else {
                $missing[$targetId] = $targetId;
            }
        }
        if ($missing !== []) {
            foreach ($this->run($this->query($definition['target'], [['id', 'IN', \array_values($missing)]])) as $row) {
                $target = $this->hydrate($definition['target'], $row);
                $targets[$target->id] = $target;
            }
        }
        foreach ($links as [$ownerId, $targetId]) {
            $byId[$ownerId]->{$relation}[] = $targets[$targetId];
        }
    }

    /**
     * @param list<array{string, string, mixed}> $where
     */
    private function query(string $role, array $where, ?int $limit = null): Query
    {
        $query = new Query(self::SCHEMA[$role]['table']);
        $query->where = $where;
        $query->limit = $limit;

        return $query;
    }

    /**
     * @return list<array<string, string>>
     */
    private function run(Query $query): array
    {
        $shape = $query->table;
        foreach ($query->where as [$column, $operator, $value]) {
            $shape .= "|{$column}{$operator}" . ($operator === 'IN' ? \count($value) : '');
        }
        foreach ($query->joins as [$table]) {
            $shape .= "+{$table}";
        }
        $this->compile($shape . ($query->limit === null ? '' : '#'), $query->sql(...));

        return $this->store->select($query);
    }

    /**
     * @param \Closure(): string $build
     */
    private function compile(string $shape, \Closure $build): string
    {
        return $this->compiled[$shape] ??= $build();
    }

    private function role(object $entity): string
    {
        return match ($entity::class) {
            User::class => 'user',
            Post::class => 'post',
            Tag::class => 'tag',
            Article::class => 'article',
        };
    }
}
