<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    const UPDATED_AT = null;

    protected $fillable = ['user_id', 'deskripsi', 'subjek_type', 'subjek_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subjek()
    {
        return $this->morphTo();
    }
}
