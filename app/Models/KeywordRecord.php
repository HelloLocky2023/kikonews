<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KeywordRecord extends Model
{
    protected $table = 'keyword_records';

    protected $fillable = ['keyword', 'search_intent', 'topic_cluster', 'target_url', 'priority', 'search_volume', 'keyword_difficulty', 'status', 'notes'];

    protected $casts = [
        'search_volume' => 'integer',
        'keyword_difficulty' => 'float',
    ];

}
