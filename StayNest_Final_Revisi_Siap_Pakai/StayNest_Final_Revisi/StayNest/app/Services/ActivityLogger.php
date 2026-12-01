<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ActivityLogger
{
    public static function log(User $user, string $deskripsi, ?Model $subjek = null): ActivityLog
    {
        return ActivityLog::create([
            'user_id' => $user->id,
            'deskripsi' => $deskripsi,
            'subjek_type' => $subjek?->getMorphClass(),
            'subjek_id' => $subjek?->getKey(),
        ]);
    }
}
