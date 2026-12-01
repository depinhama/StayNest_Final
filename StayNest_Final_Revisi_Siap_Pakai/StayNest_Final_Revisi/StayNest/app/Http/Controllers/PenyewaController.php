<?php

namespace App\Http\Controllers;

use App\Models\User;

class PenyewaController extends Controller
{
    public function index()
    {
        $penyewa = User::where('role', 'penyewa')
            ->withCount('pengajuanSewaSebagaiPenyewa')
            ->latest()
            ->paginate(15);

        return view('kelola.penyewa.index', compact('penyewa'));
    }

    public function show(User $penyewa)
    {
        abort_unless($penyewa->role === 'penyewa', 404);

        $penyewa->load(['pengajuanSewaSebagaiPenyewa.unit.properti', 'bookingSurveySebagaiPenyewa.unit']);

        return view('kelola.penyewa.show', compact('penyewa'));
    }
}
