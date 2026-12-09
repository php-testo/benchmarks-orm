<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Eloquent;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string $body
 * @property User $author
 */
class Post extends Model
{
    public $timestamps = false;
    protected $table = 'posts';
    protected $guarded = [];
    protected $casts = ['id' => 'int', 'user_id' => 'int'];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
