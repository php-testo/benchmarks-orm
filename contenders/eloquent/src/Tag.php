<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Eloquent;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 */
class Tag extends Model
{
    public $timestamps = false;
    protected $table = 'tags';
    protected $guarded = [];
    protected $casts = ['id' => 'int'];
}
