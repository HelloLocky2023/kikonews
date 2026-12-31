<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Resource extends Model
{
    use SoftDeletes;

    protected $table = 'resources';

    protected $fillable = ['category_id', 'name', 'slug', 'summary', 'content', 'resource_type', 'cover', 'file_format', 'supported_platform', 'compatible_software', 'license_type', 'commercial_use', 'modification_allowed', 'redistribution_allowed', 'resource_source', 'download_url', 'external_url', 'official_source', 'usage_instructions', 'is_free', 'is_featured', 'is_popular', 'status', 'published_at', 'last_verified_date', 'download_count', 'seo_title', 'seo_description'];

    protected $casts = [
        'commercial_use' => 'boolean',
        'modification_allowed' => 'boolean',
        'redistribution_allowed' => 'boolean',
        'is_free' => 'boolean',
        'is_featured' => 'boolean',
        'is_popular' => 'boolean',
        'published_at' => 'datetime',
        'last_verified_date' => 'date',
    ];

    public function category() { return $this->belongsTo(Category::class); }
        public function files() { return $this->hasMany(ResourceFile::class); }
        public function images() { return $this->hasMany(ResourceImage::class)->orderBy('sort_order'); }
        public function downloads() { return $this->hasMany(ResourceDownloadLog::class); }
        public function scopePublished($q) { return $q->where('status', 'published'); }
        public function isOriginal(): bool { return $this->resource_type === 'original_download'; }
        public static function typeOptions(): array { return ['original_download'=>'Original Download','external_free_resource'=>'External Free Resource','affiliate_resource'=>'Affiliate Resource','paid_resource'=>'Paid Resource']; }
    public function typeLabel(): string {
            return match ($this->resource_type) {
                'original_download' => 'Original Download',
                'external_free_resource' => 'External Free Resource',
                'affiliate_resource' => 'Affiliate Resource',
                'paid_resource' => 'Paid Resource',
                default => 'Resource',
            };
        }

}
