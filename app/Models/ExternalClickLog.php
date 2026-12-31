<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExternalClickLog extends Model
{
    protected $table = 'external_click_logs';

    protected $fillable = ['resource_id', 'source_page', 'target_url', 'ip_hash'];

    public $timestamps = false;

    public function resource() { return $this->belongsTo(Resource::class); }

}
