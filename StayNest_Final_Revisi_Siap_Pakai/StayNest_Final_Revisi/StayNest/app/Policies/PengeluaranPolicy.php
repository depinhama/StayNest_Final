<?php

namespace App\Policies;

use App\Models\Pengeluaran;
use App\Models\User;

class PengeluaranPolicy
{
    public function create(User $user): bool
    {
        return $user->isPemilik();
    }

    public function view(User $user, Pengeluaran $pengeluaran): bool
    {
        return $user->id === $pengeluaran->owner_id;
    }

    public function update(User $user, Pengeluaran $pengeluaran): bool
    {
        return $user->id === $pengeluaran->owner_id;
    }

    public function delete(User $user, Pengeluaran $pengeluaran): bool
    {
        return $user->id === $pengeluaran->owner_id;
    }
}
