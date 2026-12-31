<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResourceDownloadLog extends Model
{
    protected $table = 'resource_download_logs';

    protected $fillable = ['resource_id', 'resource_file_id', 'ip_hash', 'user_agent', 'referer'];

    public $timestamps = false;

    public function resource() { return $this->belongsTo(Resource::class); }

}
