<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Yii2;

/**
 * @property int $id
 * @property string $name
 */
final class Tag extends Record
{
    public static function tableName(): string
    {
        return 'tags';
    }
}
