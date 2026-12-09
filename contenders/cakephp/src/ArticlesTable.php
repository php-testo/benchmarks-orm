<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\CakePhp;

use Cake\ORM\Table;

final class ArticlesTable extends Table
{
    public function initialize(array $config): void
    {
        $this->setTable('articles');
        $this->setEntityClass(Article::class);
        $this->belongsToMany('Tags', [
            'className' => TagsTable::class,
            'joinTable' => 'article_tag',
            'foreignKey' => 'article_id',
            'targetForeignKey' => 'tag_id',
        ]);
    }
}
