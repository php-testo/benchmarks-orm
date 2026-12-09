<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\CakePhp;

use Cake\ORM\Table;

final class UsersTable extends Table
{
    public function initialize(array $config): void
    {
        $this->setTable('users');
        $this->setEntityClass(User::class);
        $this->hasMany('Posts', ['className' => PostsTable::class, 'foreignKey' => 'user_id']);
    }
}
