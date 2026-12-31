<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ToolComparison extends Model
{
    use SoftDeletes;

    protected $table = 'tool_comparisons';

    protected $fillable = ['title', 'slug', 'summary', 'content', 'tool_ids', 'dimensions', 'results', 'sources', 'last_verified_date', 'status', 'published_at', 'seo_title', 'seo_description'];

    protected $casts = [
        'tool_ids' => 'array',
        'dimensions' => 'array',
        'results' => 'array',
        'last_verified_date' => 'date',
        'published_at' => 'datetime',
    ];

    public function scopePublished($q) { return $q->where('status', 'published'); }

}
