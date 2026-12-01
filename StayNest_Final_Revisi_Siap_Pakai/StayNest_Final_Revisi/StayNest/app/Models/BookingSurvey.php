<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingSurvey extends Model
{
    protected $table = 'booking_survey';

    protected $fillable = ['unit_id', 'owner_id', 'penyewa_id', 'scheduled_at', 'status'];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
        ];
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function penyewa()
    {
        return $this->belongsTo(User::class, 'penyewa_id');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
