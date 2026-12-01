<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class LaporanKeuanganController extends Controller
{
    public function index(Request $request)
    {
        $ownerId = auth()->id();
        $dari = $request->input('dari') ?: now()->startOfMonth()->toDateString();
        $sampai = $request->input('sampai') ?: now()->endOfMonth()->toDateString();

        $totalPemasukan = Pembayaran::whereHas('pengajuanSewa', fn ($q) => $q->where('owner_id', $ownerId))
            ->where('status', 'terverifikasi')
            ->whereDate('tanggal_bayar', '>=', $dari)
            ->whereDate('tanggal_bayar', '<=', $sampai)
            ->sum('jumlah');

        $totalPengeluaran = Pengeluaran::where('owner_id', $ownerId)
            ->whereBetween('tanggal', [$dari, $sampai])
            ->sum('jumlah');

        $labaBersih = $totalPemasukan - $totalPengeluaran;

        $pembayaran = Pembayaran::whereHas('pengajuanSewa', fn ($q) => $q->where('owner_id', $ownerId))
            ->where('status', 'terverifikasi')
            ->whereDate('tanggal_bayar', '>=', $dari)
            ->whereDate('tanggal_bayar', '<=', $sampai)
            ->with('pengajuanSewa.unit.properti')
            ->latest('tanggal_bayar')
            ->get();

        $pengeluaran = Pengeluaran::where('owner_id', $ownerId)
            ->whereBetween('tanggal', [$dari, $sampai])
            ->with('properti')
            ->latest('tanggal')
            ->get();

        return view('dashboard-pemilik.laporan-keuangan.index', compact(
            'dari', 'sampai', 'totalPemasukan', 'totalPengeluaran', 'labaBersih', 'pembayaran', 'pengeluaran'
        ));
    }
}
