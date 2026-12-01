<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePengeluaranRequest;
use App\Http\Requests\UpdatePengeluaranRequest;
use App\Models\Pengeluaran;
use App\Models\Properti;

class PengeluaranController extends Controller
{
    public function index()
    {
        $pengeluaran = Pengeluaran::where('owner_id', auth()->id())
            ->with('properti')
            ->latest('tanggal')
            ->paginate(15);

        return view('dashboard-pemilik.pengeluaran.index', compact('pengeluaran'));
    }

    public function create()
    {
        $this->authorize('create', Pengeluaran::class);

        $properti = Properti::where('owner_id', auth()->id())->orderBy('name')->get();

        return view('dashboard-pemilik.pengeluaran.create', compact('properti'));
    }

    public function store(StorePengeluaranRequest $request)
    {
        Pengeluaran::create([
            'owner_id' => auth()->id(),
            'properti_id' => $request->input('properti_id'),
            'kategori' => $request->input('kategori'),
            'jumlah' => $request->input('jumlah'),
            'tanggal' => $request->input('tanggal'),
            'keterangan' => $request->input('keterangan'),
        ]);

        return redirect()
            ->route('dashboard-pemilik.pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil dicatat.');
    }

    public function edit(Pengeluaran $pengeluaran)
    {
        $this->authorize('update', $pengeluaran);

        $properti = Properti::where('owner_id', auth()->id())->orderBy('name')->get();

        return view('dashboard-pemilik.pengeluaran.edit', compact('pengeluaran', 'properti'));
    }

    public function update(UpdatePengeluaranRequest $request, Pengeluaran $pengeluaran)
    {
        $pengeluaran->update([
            'properti_id' => $request->input('properti_id'),
            'kategori' => $request->input('kategori'),
            'jumlah' => $request->input('jumlah'),
            'tanggal' => $request->input('tanggal'),
            'keterangan' => $request->input('keterangan'),
        ]);

        return redirect()
            ->route('dashboard-pemilik.pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil diperbarui.');
    }

    public function destroy(Pengeluaran $pengeluaran)
    {
        $this->authorize('delete', $pengeluaran);

        $pengeluaran->delete();

        return redirect()
            ->route('dashboard-pemilik.pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil dihapus.');
    }
}
