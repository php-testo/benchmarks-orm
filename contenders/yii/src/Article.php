<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Yii;

use Yiisoft\ActiveRecord\ActiveQueryInterface;
use Yiisoft\ActiveRecord\ActiveRecord;

final class Article extends ActiveRecord
{
    public int $id;
    public string $title;

    public function tableName(): string
    {
        return 'articles';
    }

    public function relationQuery(string $name): ActiveQueryInterface
    {
        return match ($name) {
            'tags' => $this->hasMany(Tag::class, ['id' => 'tag_id'])->viaTable('article_tag', ['article_id' => 'id']),
            default => parent::relationQuery($name),
        };
    }

    /**
     * @return list<Tag>
     */
    public function tags(): array
    {
        return $this->relation('tags');
    }
}
