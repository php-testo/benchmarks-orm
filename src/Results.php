<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks;

/**
 * Collects the PHPBench dumps of `results/<db>/` into one document: the format `results.json` is published in,
 * described by `schema/results.schema.json`.
 *
 * Each ORM time is divided by the median of the PDO times measured alongside every contender on the same runner.
 * Each database also carries a `reference`: PDO on SQLite in memory, measured on that runner, and a `metronome`:
 * ORM-like PHP code without a database, measured on that runner.
 */
final class Results
{
    public const SCHEMA = 1;
    public const SCENARIOS = [
        'benchFindByPk' => ['findByPk', 'read', 'Find by primary key'],
        'benchList10' => ['list10', 'read', 'List of 10 rows'],
        'benchList100' => ['list100', 'read', 'List of 100 rows'],
        'benchList1000' => ['list1000', 'read', 'List of 1000 rows'],
        'benchRefetch100' => ['refetch100', 'read', '100 rows fetched again'],
        'benchArrays100' => ['arrays100', 'read', '100 rows as arrays'],
        'benchEagerBelongsTo' => ['eagerBelongsTo', 'relations', 'Eager belongs-to, 100 posts'],
        'benchEagerHasMany' => ['eagerHasMany', 'relations', 'Eager has-many, 20 users'],
        'benchEagerManyToMany' => ['eagerManyToMany', 'relations', 'Eager many-to-many, 100 articles'],
        'benchLazyBelongsTo' => ['lazyBelongsTo', 'relations', 'Lazy belongs-to, 100 posts'],
        'benchAllPosts' => ['allPosts', 'bulk', 'All 10 000 posts'],
        'benchInsert' => ['insert', 'write', 'Insert 100 users'],
        'benchInsertGraph' => ['insertGraph', 'write', 'Insert 20 users + 100 posts'],
        'benchUpdate' => ['update', 'write', 'Update 100 users'],
        'benchDelete' => ['delete', 'write', 'Delete 100 posts'],
    ];
    public const DATABASES = ['sqlite' => 'SQLite (in memory)', 'pgsql' => 'PostgreSQL', 'mysql' => 'MySQL'];

    /**
     * @return array<string, mixed> Empty databases list when there are no dumps.
     */
    public static function collect(string $dir): array
    {
        $root = Contenders::root();
        $versions = [];
        $databases = [];
        $commit = null;
        $dates = [];
        $php = null;
        $scenarios = [];

        foreach (self::DATABASES as $db => $label) {
            $dumps = [];
            foreach (\array_keys(Contenders::ALL) as $name) {
                \is_file($file = "{$dir}/{$db}/{$name}.xml") and $dumps[$name] = self::readDump($file);
            }
            if ($dumps === []) {
                continue;
            }

            $env = \json_decode((string) @\file_get_contents("{$dir}/{$db}/env.json"), true) ?: [];
            $first = \reset($dumps);
            $commit ??= $first['commit'];
            $php ??= $first['php'];
            $dates[] = $first['date'];

            $baseline = [];
            $results = [];
            foreach (self::SCENARIOS as $subject => [$id]) {
                $runs = [];
                $memory = [];
                foreach ($dumps as $dump) {
                    if (isset($dump['subjects'][Contenders::BASELINE][$subject])) {
                        $runs[] = $dump['subjects'][Contenders::BASELINE][$subject]['time'];
                        $memory[] = $dump['subjects'][Contenders::BASELINE][$subject]['memory'];
                    }
                }
                if ($runs === []) {
                    continue;
                }
                $pdo = self::median($runs);
                $baseline[$id] = ['time' => \round($pdo, 3), 'memory' => (int) self::median($memory), 'runs' => \count($runs)];

                foreach ($dumps as $name => $dump) {
                    $orm = $dump['subjects'][Contenders::ALL[$name]['class']][$subject] ?? null;
                    if ($orm === null) {
                        continue;
                    }
                    $scenarios[$subject] ??= ['revs' => $orm['revs'], 'iterations' => $orm['iterations']];
                    $results[$name][$id] = [
                        'time' => \round($orm['time'], 3),
                        'rstdev' => \round($orm['rstdev'], 2),
                        'memory' => $orm['memory'],
                        'ratio' => \round($orm['time'] / $pdo, 4),
                    ];
                }
            }

            foreach (\array_keys($dumps) as $name) {
                $version = \trim((string) @\file_get_contents("{$dir}/{$db}/{$name}.version")) ?: Contenders::version($name);
                $versions[$name][$version] = true;
            }
            $reference = self::reference($dir, $db, $baseline);
            $metronome = self::referenceRuns($dir, $db, Metronome\MetronomeBench::class);

            $databases[] = [
                'id' => $db,
                'label' => $label,
                'server' => $env['server'] ?? '?',
                'date' => $first['date'],
                'machine' => [
                    'cpu' => $env['cpu'] ?? '?',
                    'cores' => $env['cores'] ?? 0,
                    'os' => $env['os'] ?? $first['os'],
                    'runner' => $env['runner'] ?? null,
                    'php' => $first['php'],
                ],
                'baseline' => $baseline,
                ...($reference === [] ? [] : ['reference' => $reference]),
                ...($metronome === [] ? [] : ['metronome' => $metronome]),
                'results' => $results,
            ];
        }

        $tally = self::tally("{$dir}/tally");
        foreach (\array_keys($tally['results'] ?? []) as $name) {
            $version = \trim((string) @\file_get_contents("{$dir}/tally/{$name}.version")) ?: Contenders::version($name);
            $versions[$name][$version] = true;
        }

        $contenders = [];
        foreach (Contenders::ALL as $name => $contender) {
            if (!isset($versions[$name])) {
                continue;
            }
            \count($versions[$name]) === 1
                or throw new \RuntimeException("{$name} was measured in different versions: " . \implode(', ', \array_keys($versions[$name])));
            $contenders[] = [
                'id' => $name,
                'label' => $contender['label'],
                'short' => $contender['short'],
                'package' => $contender['package'],
                'version' => \array_key_first($versions[$name]),
            ];
        }

        $server = \getenv('GITHUB_SERVER_URL');
        $repository = \getenv('GITHUB_REPOSITORY') ?: 'php-testo/benchmarks-orm';
        $run = \getenv('GITHUB_RUN_ID');
        \rsort($dates);

        return [
            'schema' => self::SCHEMA,
            'release' => self::release(),
            'date' => $dates[0] ?? \date(\DATE_ATOM),
            'source' => [
                'repository' => $repository,
                'commit' => $commit,
                'run' => $server && $run ? "{$server}/{$repository}/actions/runs/{$run}" : null,
            ],
            'php' => $php,
            'scenarios' => \array_values(\array_map(
                static fn(string $subject): array => [
                    'id' => self::SCENARIOS[$subject][0],
                    'group' => self::SCENARIOS[$subject][1],
                    'label' => self::SCENARIOS[$subject][2],
                    ...$scenarios[$subject],
                ],
                \array_keys(\array_intersect_key(self::SCENARIOS, $scenarios)),
            )),
            'contenders' => $contenders,
            'databases' => $databases,
            ...($tally === null ? [] : ['tally' => $tally]),
        ];
    }

    /**
     * The version of this repository the results belong to: on the release branch, the upcoming release.
     */
    public static function release(): string
    {
        $manifest = \json_decode((string) \file_get_contents(Contenders::root() . '/.github/version.json'), true);

        return $manifest['.'] ?? throw new \RuntimeException('.github/version.json has no version.');
    }

    /**
     * @param list<float> $values
     */
    public static function median(array $values): float
    {
        \sort($values);
        $n = \count($values);

        return $n === 0 ? \NAN : ($n % 2 ? $values[\intdiv($n, 2)] : ($values[$n / 2 - 1] + $values[$n / 2]) / 2);
    }

    /**
     * PDO on SQLite in memory, measured on the runner of `$db`: what the queries cost in PHP without a database
     * server, on the same machine as the contenders. On SQLite that is the baseline itself.
     *
     * @param array<string, array{time: float, memory: int, runs: int}> $baseline Keyed by scenario id.
     * @return array<string, array{time: float, runs: int}> Keyed by scenario id; empty when the runner measured none.
     */
    private static function reference(string $dir, string $db, array $baseline): array
    {
        if ($db === 'sqlite') {
            return \array_map(static fn(array $pdo): array => ['time' => $pdo['time'], 'runs' => $pdo['runs']], $baseline);
        }

        return self::referenceRuns($dir, $db, Contenders::BASELINE);
    }

    /**
     * The median times of one class over the reference runs of `$db`.
     *
     * @return array<string, array{time: float, runs: int}> Keyed by scenario id; empty when the runner measured none.
     */
    private static function referenceRuns(string $dir, string $db, string $class): array
    {
        $dumps = \array_map(self::readDump(...), \glob("{$dir}/{$db}/reference-*.xml") ?: []);
        $reference = [];
        foreach (self::SCENARIOS as $subject => [$id]) {
            $runs = [];
            foreach ($dumps as $dump) {
                isset($dump['subjects'][$class][$subject]) and $runs[] = $dump['subjects'][$class][$subject]['time'];
            }
            $runs === [] or $reference[$id] = ['time' => \round(self::median($runs), 3), 'runs' => \count($runs)];
        }

        return $reference;
    }

    /**
     * The counts of `bin/count`: one call of each scenario on SQLite in memory under CodSpeed's CPU simulation.
     * The ratio is of the cycles, which add the simulated cache misses to the instructions.
     *
     * @return array<string, mixed>|null Null when nothing was counted.
     */
    private static function tally(string $dir): ?array
    {
        $counts = [];
        foreach (\glob("{$dir}/*/*.json") ?: [] as $file) {
            $result = \json_decode((string) \file_get_contents($file), true, flags: \JSON_THROW_ON_ERROR);
            $subject = \substr(\strrchr($result['id'], ':'), 1);
            $id = self::SCENARIOS[$subject][0] ?? throw new \RuntimeException("{$file}: unknown scenario `{$subject}`.");
            $metrics = $result['metrics'] ?? throw new \RuntimeException("{$file}: not counted: {$result['failure']}");
            $counts[\basename(\dirname($file))][$id] = [
                'instructions' => (int) $metrics['instructions'],
                'cycles' => (int) $metrics['cycles'],
                'memory' => (int) $metrics['memory'],
            ];
        }
        if ($counts === []) {
            return null;
        }

        $order = \array_column(self::SCENARIOS, 0);
        $sort = static fn(array $byScenario): array => \array_replace(
            \array_intersect_key(\array_fill_keys($order, null), $byScenario),
            $byScenario,
        );
        $baseline = $sort($counts['pdo'] ?? throw new \RuntimeException("{$dir}/pdo: the PDO baseline was not counted."));
        $results = [];
        foreach (\array_keys(Contenders::ALL) as $name) {
            foreach ($sort($counts[$name] ?? []) as $id => $metrics) {
                $results[$name][$id] = [
                    ...$metrics,
                    'ratio' => \round($metrics['cycles'] / $baseline[$id]['cycles'], 4),
                ];
            }
        }

        $env = \json_decode((string) @\file_get_contents("{$dir}/env.json"), true) ?: [];
        $composer = \json_decode((string) \file_get_contents(Contenders::root() . '/vendor-bin/tally/composer.json'), true);

        return [
            'version' => $composer['require']['phpstan/tally'],
            'machine' => [
                'cpu' => $env['cpu'] ?? '?',
                'cores' => $env['cores'] ?? 0,
                'os' => $env['os'] ?? '?',
                'runner' => $env['runner'] ?? null,
                'php' => $env['php'] ?? '?',
            ],
            'baseline' => $baseline,
            'results' => $results,
        ];
    }

    /**
     * @return array{
     *     php: string, os: string, date: string, commit: ?string,
     *     subjects: array<string, array<string, array{time: float, rstdev: float, memory: int, revs: int, iterations: int}>>
     * }
     */
    private static function readDump(string $file): array
    {
        $xml = \simplexml_load_file($file) ?: throw new \RuntimeException("Cannot read {$file}.");
        $subjects = [];
        foreach ($xml->suite->benchmark as $benchmark) {
            $class = \ltrim((string) $benchmark['class'], '\\');
            foreach ($benchmark->subject as $subject) {
                $variant = $subject->variant;
                $memory = 0;
                $iterations = 0;
                foreach ($variant->iteration as $iteration) {
                    $memory = \max($memory, (int) $iteration['mem-peak']);
                    ++$iterations;
                }
                $subjects[$class][(string) $subject['name']] = [
                    'time' => (float) $variant->stats['mode'],
                    'rstdev' => (float) $variant->stats['rstdev'],
                    'memory' => $memory,
                    'revs' => (int) $variant['revs'],
                    'iterations' => $iterations,
                ];
            }
        }

        return [
            'php' => (string) ($xml->xpath('//env/php/value[@name="version"]')[0] ?? '?'),
            'os' => (string) ($xml->xpath('//env/uname/value[@name="os"]')[0] ?? '?'),
            'date' => (string) $xml->suite['date'],
            'commit' => ((string) ($xml->xpath('//env/vcs/value[@name="version"]')[0] ?? '')) ?: null,
            'subjects' => $subjects,
        ];
    }
}
