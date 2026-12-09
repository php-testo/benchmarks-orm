<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks;

/**
 * The ORMs under test. Each lives in `contenders/<name>` with its own `composer.json` and runs in its own processes.
 */
final class Contenders
{
    public const ALL = [
        'cycle-mapper' => [
            'label' => 'Cycle DataMapper',
            'short' => 'Cycle DM',
            'package' => 'cycle/orm',
            'class' => CycleMapper\CycleMapperBench::class,
        ],
        'cycle-ar' => [
            'label' => 'Cycle ActiveRecord',
            'short' => 'Cycle AR',
            'package' => 'cycle/active-record',
            'class' => CycleAr\CycleArBench::class,
        ],
        'doctrine' => ['label' => 'Doctrine ORM', 'short' => 'Doctrine', 'package' => 'doctrine/orm', 'class' => Doctrine\DoctrineBench::class],
        'eloquent' => ['label' => 'Eloquent', 'short' => 'Eloquent', 'package' => 'illuminate/database', 'class' => Eloquent\EloquentBench::class],
        'yii' => ['label' => 'Yii3 ActiveRecord', 'short' => 'Yii3 AR', 'package' => 'yiisoft/active-record', 'class' => Yii\YiiBench::class],
        'yii2' => ['label' => 'Yii2 ActiveRecord', 'short' => 'Yii2 AR', 'package' => 'yiisoft/yii2', 'class' => Yii2\Yii2Bench::class],
        'cakephp' => ['label' => 'CakePHP ORM', 'short' => 'CakePHP', 'package' => 'cakephp/orm', 'class' => CakePhp\CakePhpBench::class],
    ];
    public const BASELINE = Pdo\PdoBench::class;

    public static function root(): string
    {
        return \dirname(__DIR__);
    }

    /**
     * The file of the contender's benchmark class.
     */
    public static function benchFile(string $name): string
    {
        $class = self::ALL[$name]['class'] ?? throw new \InvalidArgumentException("Unknown contender `{$name}`.");

        return self::root() . "/contenders/{$name}/bench/" . \substr(\strrchr($class, '\\'), 1) . '.php';
    }

    /**
     * The installed version of the contender's package, from its `composer.lock`.
     */
    public static function version(string $name): string
    {
        $lock = self::root() . "/contenders/{$name}/composer.lock";
        $package = self::ALL[$name]['package'];
        foreach (\json_decode((string) @\file_get_contents($lock), true)['packages'] ?? [] as $installed) {
            if ($installed['name'] === $package) {
                return \ltrim($installed['version'], 'v');
            }
        }

        return '?';
    }
}
