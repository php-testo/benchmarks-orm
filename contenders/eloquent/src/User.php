<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Eloquent;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property int $age
 */
class User extends Model
{
    public $timestamps = false;
    protected $table = 'users';
    protected $guarded = [];
    protected $casts = ['id' => 'int', 'age' => 'int'];

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'user_id');
    }
}
