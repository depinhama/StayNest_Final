<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['unit_id', 'penyewa_id', 'pengajuan_sewa_id', 'rating', 'comment'];

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function penyewa()
    {
        return $this->belongsTo(User::class, 'penyewa_id');
    }

    public function pengajuanSewa()
    {
        return $this->belongsTo(PengajuanSewa::class, 'pengajuan_sewa_id');
    }
}
