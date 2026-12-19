<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Metronome;

/**
 * A SELECT as the mapper builds it. The store returns rows in id order, the only order the scenarios use.
 */
final class Query
{
    /** @var list<array{string, string, mixed}> Column, operator (`=`, `<=`, `IN`), value. */
    public array $where = [];

    /** @var list<array{string, string, string}> Joined table, the column holding its id, the prefix of its columns. */
    public array $joins = [];

    public ?int $limit = null;

    public function __construct(
        public readonly string $table,
    ) {}

    /**
     * The SQL a driver would receive: the mapper compiles it once per shape of the query.
     */
    public function sql(): string
    {
        $sql = "SELECT {$this->table}.*";
        foreach ($this->joins as [$table, , $prefix]) {
            $sql .= ", {$prefix}.*";
        }
        $sql .= " FROM {$this->table}";
        foreach ($this->joins as [$table, $column, $prefix]) {
            $sql .= " JOIN {$table} {$prefix} ON {$prefix}.id = {$this->table}.{$column}";
        }
        $conditions = [];
        foreach ($this->where as [$column, $operator, $value]) {
            $conditions[] = $operator === 'IN'
                ? "{$this->table}.{$column} IN (" . \implode(', ', \array_fill(0, \count($value), '?')) . ')'
                : "{$this->table}.{$column} {$operator} ?";
        }
        $conditions === [] or $sql .= ' WHERE ' . \implode(' AND ', $conditions);

        return $sql . " ORDER BY {$this->table}.id" . ($this->limit === null ? '' : ' LIMIT ?');
    }
}
