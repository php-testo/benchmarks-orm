<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Metronome;

/**
 * A to-one relation not loaded yet.
 */
final class Reference
{
    public function __construct(
        public readonly string $role,
        public readonly int $id,
    ) {}
}
