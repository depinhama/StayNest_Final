<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOwnerVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || $user->verification_status !== 'terverifikasi') {
            return redirect()
                ->route('dashboard-pemilik.verifikasi.create')
                ->with('error', 'Anda harus menyelesaikan verifikasi akun pemilik terlebih dahulu sebelum mengelola properti/unit.');
        }

        return $next($request);
    }
}
