<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Yii2;

use yii\db\ActiveQuery;

/**
 * @property int $id
 * @property string $title
 * @property list<Tag> $tags
 */
final class Article extends Record
{
    public static function tableName(): string
    {
        return 'articles';
    }

    public function getTags(): ActiveQuery
    {
        return $this->hasMany(Tag::class, ['id' => 'tag_id'])->viaTable('article_tag', ['article_id' => 'id']);
    }
}
