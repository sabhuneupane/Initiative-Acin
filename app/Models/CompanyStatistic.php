<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyStatistic extends Model
{
    protected $fillable = ['label', 'value', 'sort_order'];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }
}
