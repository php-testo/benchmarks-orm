<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Yii2;

use yii\db\ActiveQuery;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property int $age
 * @property string $created_at
 * @property list<Post> $posts
 */
final class User extends Record
{
    public static function tableName(): string
    {
        return 'users';
    }

    public function getPosts(): ActiveQuery
    {
        return $this->hasMany(Post::class, ['user_id' => 'id']);
    }
}
