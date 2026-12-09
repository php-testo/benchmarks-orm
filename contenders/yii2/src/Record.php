<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Yii2;

use yii\db\ActiveRecord;
use yii\db\Connection;

/**
 * The benchmark runs without a Yii application, so the records take their connection from here instead of
 * `Yii::$app->db`.
 */
abstract class Record extends ActiveRecord
{
    public static Connection $connection;

    public static function getDb(): Connection
    {
        return self::$connection;
    }
}
