<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VersionUpdate extends Model
{
    protected $table = 'version_updates';

    protected $fillable = ['version', 'title', 'description', 'released_at', 'status'];

    protected $casts = [
        'released_at' => 'date',
    ];

}
