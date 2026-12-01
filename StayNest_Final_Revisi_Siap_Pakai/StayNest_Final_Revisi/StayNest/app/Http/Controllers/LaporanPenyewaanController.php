<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSewa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanPenyewaanController extends Controller
{
    protected function query(Request $request)
    {
        $user = auth()->user();

        $query = PengajuanSewa::with('unit.properti', 'penyewa');

        if (! $user->isAdmin()) {
            $query->where('owner_id', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('dari') && $request->filled('sampai')) {
            $query->whereBetween('created_at', [$request->input('dari'), $request->input('sampai')]);
        }

        return $query->latest();
    }

    public function index(Request $request)
    {
        $pengajuanSewa = $this->query($request)->paginate(15)->withQueryString();

        return view('kelola.laporan-penyewaan.index', compact('pengajuanSewa'));
    }

    public function cetakPdf(Request $request)
    {
        $pengajuanSewa = $this->query($request)->get();

        $pdf = Pdf::loadView('kelola.laporan-penyewaan.cetak', compact('pengajuanSewa'));

        return $pdf->download('laporan-penyewaan-'.now()->format('Y-m-d').'.pdf');
    }
}
