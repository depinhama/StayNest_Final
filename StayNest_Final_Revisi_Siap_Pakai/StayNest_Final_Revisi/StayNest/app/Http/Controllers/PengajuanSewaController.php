<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePengajuanSewaRequest;
use App\Models\PengajuanSewa;
use App\Models\Unit;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PengajuanSewaController extends Controller
{
    protected array $statusTransitions = [
        'diajukan' => ['ditinjau', 'ditolak'],
        'ditinjau' => ['disetujui', 'ditolak'],
        'disetujui' => ['menunggu_pembayaran'],
        'menunggu_pembayaran' => ['aktif'],
        'aktif' => ['selesai'],
        'ditolak' => [],
        'selesai' => [],
        'dibatalkan' => [],
    ];

    public function create(Unit $unit)
    {
        $this->authorize('create', PengajuanSewa::class);
        abort_unless($unit->status === 'tersedia', 409, 'Unit sedang tidak tersedia.');

        return view('pengajuan-sewa.create', compact('unit'));
    }

    public function store(StorePengajuanSewaRequest $request, Unit $unit)
    {
        $pengajuan = DB::transaction(function () use ($request, $unit) {
            $unit = Unit::query()->lockForUpdate()->findOrFail($unit->id);
            abort_unless($unit->status === 'tersedia', 409, 'Unit sedang tidak tersedia.');

            $pengajuan = PengajuanSewa::create([
                'unit_id' => $unit->id,
                'owner_id' => $unit->owner_id,
                'penyewa_id' => auth()->id(),
                'status' => 'diajukan',
                'message' => $request->validated('message'),
            ]);

            $pengajuan->statusLogs()->create([
                'status' => 'diajukan',
                'changed_by' => auth()->id(),
                'created_at' => now(),
            ]);

            return $pengajuan;
        });

        return redirect()
            ->route('pengajuan-sewa.index')
            ->with('success', 'Pengajuan sewa berhasil dikirim.');
    }

    public function index()
    {
        $pengajuanSewa = PengajuanSewa::with('unit.properti', 'unit.photos')
            ->where('penyewa_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('pengajuan-sewa.index', compact('pengajuanSewa'));
    }

    public function ownerIndex()
    {
        $query = PengajuanSewa::with('unit.properti', 'penyewa')->latest();

        if (! auth()->user()->isAdmin()) {
            $query->where('owner_id', auth()->id());
        }

        $pengajuanSewa = $query->paginate(10);

        $view = auth()->user()->isAdmin() ? 'dashboard-admin.pengajuan-sewa.index' : 'dashboard-pemilik.pengajuan-sewa.index';

        return view($view, compact('pengajuanSewa'));
    }

    public function show(PengajuanSewa $pengajuanSewa)
    {
        $this->authorize('view', $pengajuanSewa);

        $pengajuanSewa->load('unit.properti', 'penyewa', 'statusLogs.changedBy');

        if (auth()->id() === $pengajuanSewa->penyewa_id) {
            return view('pengajuan-sewa.show', compact('pengajuanSewa'));
        }

        return view('dashboard-pemilik.pengajuan-sewa.show', compact('pengajuanSewa'));
    }

    public function updateStatus(Request $request, PengajuanSewa $pengajuanSewa)
    {
        $this->authorize('updateStatus', $pengajuanSewa);

        $validated = $request->validate([
            'status' => ['required', Rule::in($this->statusTransitions[$pengajuanSewa->status] ?? [])],
            'rejection_reason' => ['required_if:status,ditolak', 'nullable', 'string', 'max:1000'],
            'tanggal_mulai' => ['required_if:status,disetujui', 'nullable', 'date'],
            'tanggal_selesai' => ['required_if:status,disetujui', 'nullable', 'date', 'after:tanggal_mulai'],
        ]);

        if ($validated['status'] === 'aktif') {
            abort_unless($pengajuanSewa->pembayaran()->where('status', 'terverifikasi')->exists(), 422, 'Sewa hanya dapat diaktifkan setelah pembayaran diverifikasi.');
        }

        DB::transaction(function () use ($pengajuanSewa, $validated) {
            $pengajuanSewa->status = $validated['status'];
            if ($validated['status'] === 'ditolak') {
                $pengajuanSewa->rejection_reason = $validated['rejection_reason'] ?? null;
            }

            if ($validated['status'] === 'disetujui') {
                $pengajuanSewa->tanggal_mulai = $validated['tanggal_mulai'];
                $pengajuanSewa->tanggal_selesai = $validated['tanggal_selesai'];
                $pengajuanSewa->harga_sewa = $pengajuanSewa->unit->price;
            }

            $pengajuanSewa->save();
            $pengajuanSewa->statusLogs()->create([
                'status' => $validated['status'],
                'changed_by' => auth()->id(),
                'created_at' => now(),
            ]);

            if ($validated['status'] === 'aktif') {
                $pengajuanSewa->unit()->update(['status' => 'tidak_tersedia']);
            }
        });

        ActivityLogger::log(
            auth()->user(),
            "Mengubah status pengajuan sewa #{$pengajuanSewa->id} menjadi {$validated['status']}",
            $pengajuanSewa
        );

        return redirect()
            ->route('pengajuan-sewa.show', $pengajuanSewa)
            ->with('success', 'Status pengajuan sewa berhasil diperbarui.');
    }

    public function cancel(PengajuanSewa $pengajuanSewa)
    {
        $this->authorize('cancel', $pengajuanSewa);

        $pengajuanSewa->update(['status' => 'dibatalkan']);

        $pengajuanSewa->statusLogs()->create([
            'status' => 'dibatalkan',
            'changed_by' => auth()->id(),
            'created_at' => now(),
        ]);

        return redirect()
            ->route('pengajuan-sewa.index')
            ->with('success', 'Pengajuan sewa berhasil dibatalkan.');
    }
}
