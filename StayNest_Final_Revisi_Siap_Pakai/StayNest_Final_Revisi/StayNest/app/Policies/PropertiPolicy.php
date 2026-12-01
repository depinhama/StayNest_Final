<?php

namespace App\Policies;

use App\Models\Properti;
use App\Models\User;

class PropertiPolicy
{
    public function create(User $user): bool
    {
        return $user->role === 'pemilik' && $user->verification_status === 'terverifikasi';
    }

    public function view(User $user, Properti $properti): bool
    {
        return $user->id === $properti->owner_id || $user->isAdmin();
    }

    public function update(User $user, Properti $properti): bool
    {
        return $user->id === $properti->owner_id || $user->isAdmin();
    }

    public function delete(User $user, Properti $properti): bool
    {
        return $user->id === $properti->owner_id;
    }
}
