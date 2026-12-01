<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    public $timestamps = false;

    protected $fillable = ['name'];

    public function units()
    {
        return $this->belongsToMany(Unit::class, 'facility_unit');
    }
}
