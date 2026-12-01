<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\PengajuanSewa;
use App\Models\User;

class DashboardAdminController extends Controller
{
    public function index()
    {
        $pengajuanPerluDitinjauCount = PengajuanSewa::whereIn('status', ['diajukan', 'ditinjau'])->count();
        $pembayaranMenungguCount = Pembayaran::where('status', 'menunggu_verifikasi')->count();
        $pembayaranBulanIniCount = Pembayaran::whereBetween('tanggal_bayar', [now()->startOfMonth(), now()->endOfMonth()])->where('status', 'terverifikasi')->count();
        $pengajuanAktifCount = PengajuanSewa::where('status', 'aktif')->count();
        $penyewaCount = User::where('role', 'penyewa')->count();
        $pembayaranTerbaru = Pembayaran::with('pengajuanSewa.penyewa', 'pengajuanSewa.unit.properti')->latest()->take(6)->get();

        return view('dashboard-admin.index', compact('pengajuanPerluDitinjauCount', 'pembayaranMenungguCount', 'pembayaranBulanIniCount', 'pengajuanAktifCount', 'penyewaCount', 'pembayaranTerbaru'));
    }
}
