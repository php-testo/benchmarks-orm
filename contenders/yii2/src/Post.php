<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Yii2;

use yii\db\ActiveQuery;

/**
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string $body
 * @property string $created_at
 * @property User $author
 */
final class Post extends Record
{
    public static function tableName(): string
    {
        return 'posts';
    }

    public function getAuthor(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}
