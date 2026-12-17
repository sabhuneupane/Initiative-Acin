<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'slug', 'logo', 'description', 'published', 'sort_order'];

    protected function casts(): array
    {
        return [
            'published' => 'boolean',
        ];
    }
}
