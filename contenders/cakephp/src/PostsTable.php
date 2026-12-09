<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\CakePhp;

use Cake\ORM\Table;

final class PostsTable extends Table
{
    public function initialize(array $config): void
    {
        $this->setTable('posts');
        $this->setEntityClass(Post::class);
        $this->belongsTo('Authors', ['className' => UsersTable::class, 'foreignKey' => 'user_id']);
    }
}
