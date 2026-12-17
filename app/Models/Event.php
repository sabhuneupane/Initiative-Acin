<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use SoftDeletes;

    protected $fillable = ['title', 'slug', 'description', 'event_date', 'location', 'published'];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'published' => 'boolean',
        ];
    }
}
