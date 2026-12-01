<?php

namespace App\Policies;

use App\Models\BookingSurvey;
use App\Models\User;

class BookingSurveyPolicy
{
    public function view(User $user, BookingSurvey $booking): bool
    {
        return $user->id === $booking->penyewa_id || $user->id === $booking->owner_id;
    }

    public function create(User $user): bool
    {
        return $user->role === 'penyewa';
    }

    public function updateStatus(User $user, BookingSurvey $booking): bool
    {
        return $user->id === $booking->owner_id;
    }

    public function cancel(User $user, BookingSurvey $booking): bool
    {
        return $user->id === $booking->penyewa_id && $booking->status === 'diajukan';
    }
}
