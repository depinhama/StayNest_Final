<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $fillable = [
        'properti_id',
        'owner_id',
        'name',
        'description',
        'price',
        'price_unit',
        'room_size',
        'status',
    ];

    public function properti()
    {
        return $this->belongsTo(Properti::class, 'properti_id');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function photos()
    {
        return $this->hasMany(UnitPhoto::class, 'unit_id');
    }

    public function facilities()
    {
        return $this->belongsToMany(Facility::class, 'facility_unit');
    }

    public function pengajuanSewa()
    {
        return $this->hasMany(PengajuanSewa::class, 'unit_id');
    }

    public function bookingSurvey()
    {
        return $this->hasMany(BookingSurvey::class, 'unit_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'unit_id');
    }
}
