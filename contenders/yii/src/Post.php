<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Yii;

use Yiisoft\ActiveRecord\ActiveQueryInterface;
use Yiisoft\ActiveRecord\ActiveRecord;

final class Post extends ActiveRecord
{
    public int $id;
    public int $user_id;
    public string $title;
    public string $body;

    public function tableName(): string
    {
        return 'posts';
    }

    public function relationQuery(string $name): ActiveQueryInterface
    {
        return match ($name) {
            'author' => $this->hasOne(User::class, ['id' => 'user_id']),
            default => parent::relationQuery($name),
        };
    }

    public function author(): User
    {
        return $this->relation('author');
    }
}
