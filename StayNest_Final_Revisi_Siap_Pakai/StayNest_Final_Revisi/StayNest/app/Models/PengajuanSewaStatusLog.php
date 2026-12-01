<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanSewaStatusLog extends Model
{
    protected $table = 'pengajuan_sewa_status_logs';

    public $timestamps = false;

    protected $fillable = ['pengajuan_sewa_id', 'status', 'changed_by', 'created_at'];

    public function pengajuanSewa()
    {
        return $this->belongsTo(PengajuanSewa::class, 'pengajuan_sewa_id');
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
