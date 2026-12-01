<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanSewa extends Model
{
    protected $table = 'pengajuan_sewa';

    protected $fillable = [
        'unit_id', 'owner_id', 'penyewa_id', 'status', 'message', 'rejection_reason',
        'tanggal_mulai', 'tanggal_selesai', 'harga_sewa',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'harga_sewa' => 'decimal:2',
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

    public function statusLogs()
    {
        return $this->hasMany(PengajuanSewaStatusLog::class, 'pengajuan_sewa_id');
    }

    public function review()
    {
        return $this->hasOne(Review::class, 'pengajuan_sewa_id');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'pengajuan_sewa_id');
    }
}
