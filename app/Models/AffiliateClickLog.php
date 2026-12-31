<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AffiliateClickLog extends Model
{
    protected $table = 'affiliate_click_logs';

    protected $fillable = ['tool_id', 'resource_id', 'source_page', 'target_url', 'affiliate_network', 'ip_hash'];

    public $timestamps = false;

    public function tool() { return $this->belongsTo(Tool::class); }

}
