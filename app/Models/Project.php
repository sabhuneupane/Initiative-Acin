<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use SoftDeletes;

    protected $fillable = ['title', 'slug', 'client_organization', 'sector_id', 'service_id', 'location', 'start_date', 'completion_date', 'status', 'description', 'scope_of_work', 'image', 'featured', 'published', 'sort_order'];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'completion_date' => 'date',
            'featured' => 'boolean',
            'published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function sector() { return $this->belongsTo(Sector::class); }
    public function service() { return $this->belongsTo(Service::class); }
}
