<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\CakePhp;

use Cake\ORM\Table;

final class TagsTable extends Table
{
    public function initialize(array $config): void
    {
        $this->setTable('tags');
        $this->setEntityClass(Tag::class);
    }
}
