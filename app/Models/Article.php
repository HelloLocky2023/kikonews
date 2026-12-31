<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model
{
    use SoftDeletes;

    protected $table = 'articles';

    protected $fillable = ['category_id', 'author_id', 'title', 'slug', 'summary', 'content', 'toc', 'cover', 'status', 'is_featured', 'views', 'published_at', 'seo_title', 'seo_description'];

    protected $casts = [
        'published_at' => 'datetime',
        'is_featured' => 'boolean',
        'views' => 'integer',
    ];

    public function category() { return $this->belongsTo(Category::class); }
        public function author() { return $this->belongsTo(User::class, 'author_id'); }
        public function tags() { return $this->belongsToMany(Tag::class, 'article_tags'); }
        public function scopePublished($q) { return $q->where('status', 'published')->whereNotNull('published_at'); }
        public function readingMinutes(): int { return max(2, (int) ceil(str_word_count(strip_tags($this->content)) / 220)); }

}
