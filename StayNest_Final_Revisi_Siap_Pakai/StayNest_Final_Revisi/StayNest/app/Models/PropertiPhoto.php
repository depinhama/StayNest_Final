<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertiPhoto extends Model
{
    protected $table = 'properti_photos';

    protected $fillable = ['properti_id', 'photo_url'];

    public function properti()
    {
        return $this->belongsTo(Properti::class, 'properti_id');
    }
}
