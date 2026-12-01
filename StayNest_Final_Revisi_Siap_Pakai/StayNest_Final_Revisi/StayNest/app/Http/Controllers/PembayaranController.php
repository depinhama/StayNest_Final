<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePembayaranRequest;
use App\Models\Pembayaran;
use App\Models\PengajuanSewa;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = Pembayaran::with('pengajuanSewa.unit.properti', 'pengajuanSewa.penyewa');

        if ($user->isPemilik()) {
            $query->whereHas('pengajuanSewa', fn ($q) => $q->where('owner_id', $user->id));
        } elseif ($user->isPenyewa()) {
            $query->whereHas('pengajuanSewa', fn ($q) => $q->where('penyewa_id', $user->id));
        }

        $pembayaran = $query->latest('tanggal_bayar')->paginate(15);
        return view('kelola.pembayaran.index', compact('pembayaran'));
    }

    public function create(PengajuanSewa $pengajuanSewa)
    {
        $this->authorize('create', Pembayaran::class);
        $pengajuanSewa->load('unit.properti', 'penyewa');
        return view('kelola.pembayaran.create', compact('pengajuanSewa'));
    }

    // Pencatatan manual oleh petugas untuk pembayaran tunai/transfer yang sudah diterima.
    public function store(StorePembayaranRequest $request, PengajuanSewa $pengajuanSewa)
    {
        $this->authorize('create', Pembayaran::class);

        $pembayaran = Pembayaran::create([
            'pengajuan_sewa_id' => $pengajuanSewa->id,
            'jumlah' => $request->input('jumlah'),
            'tanggal_bayar' => $request->input('tanggal_bayar'),
            'metode_pembayaran' => $request->input('metode_pembayaran'),
            'catatan' => $request->input('catatan'),
            'status' => 'terverifikasi',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'dicatat_oleh' => auth()->id(),
        ]);

        if ($pengajuanSewa->status === 'menunggu_pembayaran') {
            DB::transaction(function () use ($pengajuanSewa) {
                $pengajuanSewa->update(['status' => 'aktif']);
                $pengajuanSewa->unit()->update(['status' => 'tidak_tersedia']);
                $pengajuanSewa->statusLogs()->create(['status' => 'aktif', 'changed_by' => auth()->id()]);
            });
        }

        ActivityLogger::log(auth()->user(), "Mencatat pembayaran Rp{$pembayaran->jumlah} untuk pengajuan sewa #{$pengajuanSewa->id}", $pembayaran);

        return redirect()->route('kelola.pembayaran.index')->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function submitForm(PengajuanSewa $pengajuanSewa)
    {
        abort_unless(auth()->user()->isPenyewa() && auth()->id() === $pengajuanSewa->penyewa_id && $pengajuanSewa->status === 'menunggu_pembayaran', 403);
        $pengajuanSewa->load('unit.properti');
        return view('pengajuan-sewa.pembayaran', compact('pengajuanSewa'));
    }

    public function submit(Request $request, PengajuanSewa $pengajuanSewa)
    {
        abort_unless(auth()->user()->isPenyewa() && auth()->id() === $pengajuanSewa->penyewa_id && $pengajuanSewa->status === 'menunggu_pembayaran', 403);

        $validated = $request->validate([
            'metode_pembayaran' => ['required', 'in:transfer_bank,qris'],
            'bukti_pembayaran' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $sudahMengirim = $pengajuanSewa->pembayaran()
            ->whereIn('status', ['menunggu_verifikasi', 'terverifikasi'])->exists();

        if ($sudahMengirim) {
            return back()->withErrors(['bukti_pembayaran' => 'Pembayaran untuk pengajuan ini sudah dikirim atau sudah diverifikasi.'])->withInput();
        }

        $path = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'private');

        $pembayaran = $pengajuanSewa->pembayaran()->create([
            'jumlah' => $pengajuanSewa->harga_sewa ?? $pengajuanSewa->unit->price,
            'tanggal_bayar' => now()->toDateString(),
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'catatan' => $validated['catatan'] ?? null,
            'status' => 'menunggu_verifikasi',
            'bukti_pembayaran' => $path,
            'dicatat_oleh' => auth()->id(),
        ]);

        ActivityLogger::log(auth()->user(), "Mengirim bukti pembayaran untuk pengajuan sewa #{$pengajuanSewa->id}", $pembayaran);

        return redirect()->route('pengajuan-sewa.index')->with('success', 'Bukti pembayaran berhasil dikirim. Menunggu pemeriksaan pemilik/admin.');
    }

    public function verify(Request $request, Pembayaran $pembayaran)
    {
        $this->authorize('verify', $pembayaran);
        $validated = $request->validate([
            'status' => ['required', 'in:terverifikasi,ditolak'],
            'catatan_verifikasi' => ['nullable', 'string', 'max:1000'],
        ]);

        abort_unless($pembayaran->status === 'menunggu_verifikasi', 422, 'Pembayaran ini sudah diproses.');
        if ($validated['status'] === 'terverifikasi') {
            abort_unless(
                $pembayaran->pengajuanSewa->status === 'menunggu_pembayaran',
                422,
                'Pengajuan sewa tidak sedang menunggu pembayaran.'
            );
        }

        DB::transaction(function () use ($pembayaran, $validated) {
            $pembayaran->update([
                'status' => $validated['status'],
                'verified_by' => auth()->id(),
                'verified_at' => now(),
                'catatan' => trim(($pembayaran->catatan ? $pembayaran->catatan."\n" : '').($validated['catatan_verifikasi'] ?? '')),
            ]);

            if ($validated['status'] === 'terverifikasi') {
                $pengajuan = $pembayaran->pengajuanSewa;
                $pengajuan->update(['status' => 'aktif']);
                $pengajuan->unit()->update(['status' => 'tidak_tersedia']);
                $pengajuan->statusLogs()->create(['status' => 'aktif', 'changed_by' => auth()->id()]);
            }
        });

        ActivityLogger::log(auth()->user(), "Memproses pembayaran #{$pembayaran->id}: {$validated['status']}", $pembayaran);

        return back()->with('success', $validated['status'] === 'terverifikasi'
            ? 'Pembayaran diverifikasi. Status sewa sekarang aktif.'
            : 'Pembayaran ditolak. Penyewa dapat mengirim ulang bukti pembayaran.');
    }

    public function proof(Pembayaran $pembayaran)
    {
        $this->authorize('view', $pembayaran);

        $path = $pembayaran->bukti_pembayaran;
        abort_unless($path, 404);

        $privateDisk = Storage::disk('private');
        $publicDisk = Storage::disk('public');

        // Pindahkan bukti lama dari disk publik saat pertama kali diakses secara sah.
        if (! $privateDisk->exists($path) && $publicDisk->exists($path)) {
            $copied = $privateDisk->put($path, $publicDisk->get($path));
            if ($copied) {
                $publicDisk->delete($path);
            }
        }

        abort_unless($privateDisk->exists($path), 404);

        return $privateDisk->response($path, basename($path), [], 'inline');
    }

    public function show(Pembayaran $pembayaran)
    {
        $this->authorize('view', $pembayaran);
        $pembayaran->load('pengajuanSewa.unit.properti', 'pengajuanSewa.penyewa', 'pencatat', 'verifier');
        return view('kelola.pembayaran.show', compact('pembayaran'));
    }
}
