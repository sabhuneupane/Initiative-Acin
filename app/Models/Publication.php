<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Publication extends Model
{
    use SoftDeletes;

    protected $fillable = ['title', 'slug', 'author', 'publication_category_id', 'publication_date', 'description', 'pdf_path', 'featured', 'published', 'sort_order'];

    protected function casts(): array
    {
        return [
            'publication_date' => 'date',
            'featured' => 'boolean',
            'published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function category() { return $this->belongsTo(PublicationCategory::class, 'publication_category_id'); }
}
