<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;

    protected $table = 'categories';

    protected $fillable = ['parent_id', 'name', 'slug', 'description', 'cover', 'seo_title', 'seo_description', 'sort_order', 'status'];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function parent() { return $this->belongsTo(Category::class, 'parent_id'); }
        public function children() { return $this->hasMany(Category::class, 'parent_id')->orderBy('sort_order'); }
        public function articles() { return $this->hasMany(Article::class); }
        public function resources() { return $this->hasMany(Resource::class); }
        public function scopePublished($q) { return $q->where('status', 'published'); }
        public function scopeTopLevel($q) { return $q->whereNull('parent_id'); }

}
