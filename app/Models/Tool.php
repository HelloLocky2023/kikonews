<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tool extends Model
{
    use SoftDeletes;

    protected $table = 'tools';

    protected $fillable = ['tool_category_id', 'category_id', 'name', 'slug', 'kind', 'logo', 'official_url', 'affiliate_url', 'affiliate_network', 'affiliate_status', 'affiliate_disclosure', 'description', 'features', 'free_plan', 'paid_plan', 'pricing', 'pros', 'cons', 'best_for', 'alternatives', 'supported_platforms', 'last_verified_date', 'is_featured', 'status', 'seo_title', 'seo_description'];

    protected $casts = [
        'last_verified_date' => 'date',
        'is_featured' => 'boolean',
    ];

    public function toolCategory() { return $this->belongsTo(ToolCategory::class); }
        public function category() { return $this->belongsTo(Category::class); }
        public function scopePublished($q) { return $q->where('status', 'published'); }
        public function scopeAi($q) { return $q->where('kind', 'ai'); }
        public function scopeCreator($q) { return $q->where('kind', 'creator'); }
        public static function kindOptions(): array { return ['ai'=>'AI Creation Tool','creator'=>'Creator Tool']; }
    public function hasApprovedAffiliate(): bool { return $this->affiliate_status === 'approved' && !empty($this->affiliate_url); }
        public function lines(?string $field): array {
            if (!$field) return [];
            return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $field))));
        }

}
