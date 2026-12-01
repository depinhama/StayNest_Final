<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'pengajuan_sewa_id', 'jumlah', 'tanggal_bayar', 'metode_pembayaran',
        'catatan', 'status', 'bukti_pembayaran', 'dicatat_oleh', 'verified_by', 'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'decimal:2',
            'tanggal_bayar' => 'date',
            'verified_at' => 'datetime',
        ];
    }

    public function pengajuanSewa()
    {
        return $this->belongsTo(PengajuanSewa::class, 'pengajuan_sewa_id');
    }

    public function pencatat()
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
