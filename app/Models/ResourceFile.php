<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResourceFile extends Model
{
    protected $table = 'resource_files';

    protected $fillable = ['resource_id', 'file_name', 'file_path', 'file_size', 'mime_type', 'format', 'is_primary'];

    protected $casts = [
        'is_primary' => 'boolean',
        'file_size' => 'integer',
    ];

    public function resource() { return $this->belongsTo(Resource::class); }

}
