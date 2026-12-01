<?php

namespace App\Policies;

use App\Models\PengajuanSewa;
use App\Models\Unit;
use App\Models\User;

class ReviewPolicy
{
    public function create(User $user, Unit $unit): bool
    {
        return PengajuanSewa::where('penyewa_id', $user->id)
            ->where('unit_id', $unit->id)
            ->where('status', 'selesai')
            ->exists();
    }
}
