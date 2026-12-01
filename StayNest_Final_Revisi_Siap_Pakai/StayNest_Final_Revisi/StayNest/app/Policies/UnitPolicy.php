<?php

namespace App\Policies;

use App\Models\Unit;
use App\Models\User;

class UnitPolicy
{
    public function create(User $user): bool
    {
        return $user->role === 'pemilik' && $user->verification_status === 'terverifikasi';
    }

    public function view(User $user, Unit $unit): bool
    {
        return $user->id === $unit->owner_id || $user->isAdmin();
    }

    public function update(User $user, Unit $unit): bool
    {
        return $user->id === $unit->owner_id || $user->isAdmin();
    }

    public function updateStatus(User $user, Unit $unit): bool
    {
        return $user->id === $unit->owner_id || $user->isAdmin();
    }

    public function delete(User $user, Unit $unit): bool
    {
        return $user->id === $unit->owner_id;
    }
}
