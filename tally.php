<?php

declare(strict_types=1);

/**
 * Tally's configuration, loaded by `tally run` and by every process that counts a case. Tally has a composer project
 * of its own in `vendor-bin/tally`, so the benchmarks and the contender named by `CONTENDER` are loaded from here.
 */
require __DIR__ . '/bootstrap.php';

return Tally\Configuration::create()
    ->withPaths([__DIR__ . '/tally'])
    // JIT off: compiled traces would make the counts depend on what ran before.
    ->withIniEntries(['memory_limit=1G', 'opcache.enable_cli=1', 'opcache.jit=disable'])
    // Tally drops every other variable. `DB` stays out with them, so every case runs on SQLite in memory.
    ->withEnvironmentVariables(['PATH', 'HOME', 'TMPDIR', 'LANG', 'LC_ALL', 'PHPRC', 'PHP_INI_SCAN_DIR', 'CONTENDER']);
