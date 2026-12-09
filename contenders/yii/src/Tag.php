<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Yii;

use Yiisoft\ActiveRecord\ActiveRecord;

final class Tag extends ActiveRecord
{
    public int $id;
    public string $name;

    public function tableName(): string
    {
        return 'tags';
    }
}
