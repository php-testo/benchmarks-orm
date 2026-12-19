<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Tally;

use DbInterop\Benchmarks\Contenders;
use DbInterop\Benchmarks\OrmBench;
use Tally\Attribute\Before;
use Tally\Attribute\Warmup;

/**
 * The scenarios of {@see OrmBench} for Tally, which counts the CPU instructions and cycles of one call instead of
 * timing many. Runs the contender named by `CONTENDER`, or the PDO baseline without one, on SQLite in memory.
 *
 * The warm-up call loads the classes and, in `benchRefetch100`, fills the identity map that the counted call reuses.
 */
#[Warmup(1)]
final class ScenarioBench
{
    private OrmBench $bench;

    #[Before]
    public function boot(): void
    {
        $name = \getenv('CONTENDER') ?: null;
        // A contender's autoloader does not cover its `bench/` directory.
        $name === null or require_once Contenders::benchFile($name);
        $class = $name === null ? Contenders::BASELINE : Contenders::ALL[$name]['class'];
        $this->bench = new $class();
        $this->bench->setUp();
    }

    public function benchFindByPk(): void
    {
        $this->bench->benchFindByPk();
    }

    public function benchList10(): void
    {
        $this->bench->benchList10();
    }

    public function benchList100(): void
    {
        $this->bench->benchList100();
    }

    public function benchList1000(): void
    {
        $this->bench->benchList1000();
    }

    public function benchRefetch100(): void
    {
        $this->bench->benchRefetch100();
    }

    public function benchArrays100(): void
    {
        $this->bench->benchArrays100();
    }

    public function benchEagerBelongsTo(): void
    {
        $this->bench->benchEagerBelongsTo();
    }

    public function benchEagerHasMany(): void
    {
        $this->bench->benchEagerHasMany();
    }

    public function benchEagerManyToMany(): void
    {
        $this->bench->benchEagerManyToMany();
    }

    public function benchLazyBelongsTo(): void
    {
        $this->bench->benchLazyBelongsTo();
    }

    public function benchAllPosts(): void
    {
        $this->bench->benchAllPosts();
    }

    public function benchInsert(): void
    {
        $this->bench->benchInsert();
    }

    public function benchInsertGraph(): void
    {
        $this->bench->benchInsertGraph();
    }

    public function benchUpdate(): void
    {
        $this->bench->benchUpdate();
    }

    public function benchDelete(): void
    {
        $this->bench->benchDelete();
    }
}
