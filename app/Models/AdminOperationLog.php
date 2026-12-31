<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminOperationLog extends Model
{
    protected $table = 'admin_operation_logs';

    protected $fillable = ['user_id', 'action', 'model', 'model_id', 'description', 'ip'];

    public $timestamps = false;

    public function user() { return $this->belongsTo(User::class); }

}
