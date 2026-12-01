<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\PengajuanSewa;
use App\Models\Pengeluaran;
use App\Models\Properti;
use App\Models\Unit;

class DashboardPemilikController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        abort_unless($user->role === 'pemilik', 403);

        $propertiCount = Properti::where('owner_id', $user->id)->count();
        $unitCount = Unit::where('owner_id', $user->id)->count();
        $pengajuanMasukCount = PengajuanSewa::where('owner_id', $user->id)->whereIn('status', ['diajukan', 'ditinjau'])->count();
        $totalPembayaranBulanIni = Pembayaran::whereHas('pengajuanSewa', fn ($q) => $q->where('owner_id', $user->id))->where('status', 'terverifikasi')->whereBetween('tanggal_bayar', [now()->startOfMonth(), now()->endOfMonth()])->sum('jumlah');
        $totalPengeluaranBulanIni = Pengeluaran::where('owner_id', $user->id)->whereBetween('tanggal', [now()->startOfMonth(), now()->endOfMonth()])->sum('jumlah');
        $pembayaranMenungguCount = Pembayaran::where('status', 'menunggu_verifikasi')->whereHas('pengajuanSewa', fn ($q) => $q->where('owner_id', $user->id))->count();
        $pengajuanTerbaru = PengajuanSewa::with('unit.properti', 'penyewa')->where('owner_id', $user->id)->latest()->take(5)->get();
        $propertiTerbaru = Properti::withCount('units')->where('owner_id', $user->id)->latest()->take(5)->get();
        $pembayaranTerbaru = Pembayaran::with('pengajuanSewa.unit.properti', 'pengajuanSewa.penyewa')
            ->whereHas('pengajuanSewa', fn ($q) => $q->where('owner_id', $user->id))
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard-pemilik.index', compact('propertiCount', 'unitCount', 'pengajuanMasukCount', 'totalPembayaranBulanIni', 'totalPengeluaranBulanIni', 'pembayaranMenungguCount', 'pengajuanTerbaru', 'propertiTerbaru', 'pembayaranTerbaru'));
    }
}
