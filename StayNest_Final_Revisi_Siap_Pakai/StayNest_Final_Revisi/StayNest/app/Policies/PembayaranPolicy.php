<?php

namespace App\Policies;

use App\Models\Pembayaran;
use App\Models\PengajuanSewa;
use App\Models\User;

class PembayaranPolicy
{
    public function create(User $user): bool
    {
        return $user->isPemilik() || $user->isAdmin();
    }

    public function submit(User $user, PengajuanSewa $pengajuan): bool
    {
        return $user->isPenyewa()
            && $user->id === $pengajuan->penyewa_id
            && $pengajuan->status === 'menunggu_pembayaran';
    }

    public function verify(User $user, Pembayaran $pembayaran): bool
    {
        return $user->isAdmin() || ($user->isPemilik()
            && $user->id === $pembayaran->pengajuanSewa->owner_id);
    }

    public function view(User $user, Pembayaran $pembayaran): bool
    {
        return $user->isAdmin()
            || $user->id === $pembayaran->pengajuanSewa->owner_id
            || $user->id === $pembayaran->pengajuanSewa->penyewa_id;
    }
}
