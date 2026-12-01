<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Properti extends Model
{
    protected $table = 'properti';

    protected $fillable = ['owner_id', 'name', 'description', 'address', 'city', 'lat', 'lng'];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function units()
    {
        return $this->hasMany(Unit::class, 'properti_id');
    }

    public function photos()
    {
        return $this->hasMany(PropertiPhoto::class, 'properti_id');
    }
}
