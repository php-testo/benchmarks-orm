<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Eloquent;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property int $id
 * @property string $title
 * @property Collection<int, Tag> $tags
 */
class Article extends Model
{
    public $timestamps = false;
    protected $table = 'articles';
    protected $guarded = [];
    protected $casts = ['id' => 'int'];

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'article_tag', 'article_id', 'tag_id');
    }
}
