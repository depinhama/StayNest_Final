<?php

namespace App\Policies;

use App\Models\PengajuanSewa;
use App\Models\User;

class PengajuanSewaPolicy
{
    public function view(User $user, PengajuanSewa $pengajuan): bool
    {
        return $user->id === $pengajuan->penyewa_id || $user->id === $pengajuan->owner_id || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->role === 'penyewa';
    }

    public function updateStatus(User $user, PengajuanSewa $pengajuan): bool
    {
        return $user->id === $pengajuan->owner_id || $user->isAdmin();
    }

    public function cancel(User $user, PengajuanSewa $pengajuan): bool
    {
        return $user->id === $pengajuan->penyewa_id
            && in_array($pengajuan->status, ['diajukan', 'ditinjau'], true);
    }
}
