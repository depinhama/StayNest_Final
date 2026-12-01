<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVerifikasiRequest;

class VerifikasiPemilikController extends Controller
{
    public function create()
    {
        $user = auth()->user();
        abort_unless($user->role === 'pemilik', 403);

        return view('verifikasi-pemilik.create', compact('user'));
    }

    public function store(StoreVerifikasiRequest $request)
    {
        $user = auth()->user();

        $ktpPath = $request->file('verification_ktp_url')->store('verifikasi', 'public');

        $certificatePath = null;
        if ($request->hasFile('verification_certificate_url')) {
            $certificatePath = $request->file('verification_certificate_url')->store('verifikasi', 'public');
        }

        $user->update([
            'verification_ktp_url' => $ktpPath,
            'verification_certificate_url' => $certificatePath,
            'verification_status' => 'menunggu_verifikasi',
        ]);

        return redirect()
            ->route('dashboard-pemilik.index')
            ->with('success', 'Dokumen verifikasi berhasil dikirim, mohon tunggu proses verifikasi.');
    }
}
