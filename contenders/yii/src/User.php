<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Yii;

use Yiisoft\ActiveRecord\ActiveQueryInterface;
use Yiisoft\ActiveRecord\ActiveRecord;

final class User extends ActiveRecord
{
    public int $id;
    public string $name;
    public string $email;
    public int $age;

    public function tableName(): string
    {
        return 'users';
    }

    public function relationQuery(string $name): ActiveQueryInterface
    {
        return match ($name) {
            'posts' => $this->hasMany(Post::class, ['user_id' => 'id']),
            default => parent::relationQuery($name),
        };
    }

    /**
     * @return list<Post>
     */
    public function posts(): array
    {
        return $this->relation('posts');
    }
}
