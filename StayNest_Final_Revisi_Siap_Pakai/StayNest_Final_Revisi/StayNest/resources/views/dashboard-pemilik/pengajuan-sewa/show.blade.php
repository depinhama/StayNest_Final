<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-neutral-900">Detail Pengajuan Sewa</h1>
    </x-slot>

    @php
        $isOwnerView = auth()->id() === $pengajuanSewa->owner_id || auth()->user()->isAdmin();
        $isNegative = in_array($pengajuanSewa->status, ['ditolak', 'dibatalkan'], true);

        $steps = $isNegative
            ? [
                ['value' => 'diajukan', 'label' => 'Diajukan'],
                ['value' => 'ditinjau', 'label' => 'Ditinjau Pemilik'],
                ['value' => $pengajuanSewa->status, 'label' => $pengajuanSewa->status === 'ditolak' ? 'Ditolak' : 'Dibatalkan'],
            ]
            : [
                ['value' => 'diajukan', 'label' => 'Diajukan'],
                ['value' => 'ditinjau', 'label' => 'Ditinjau Pemilik'],
                ['value' => 'disetujui', 'label' => 'Disetujui'],
                ['value' => 'menunggu_pembayaran', 'label' => 'Menunggu Pembayaran'],
                ['value' => 'aktif', 'label' => 'Aktif'],
                ['value' => 'selesai', 'label' => 'Selesai'],
            ];
    @endphp

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="bg-white rounded-xl border border-neutral-100 shadow-sm p-6">
            <x-status-timeline :steps="$steps" :current="$pengajuanSewa->status" />
        </div>

        <div class="bg-white rounded-xl border border-neutral-100 shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-neutral-900">Informasi Pengajuan</h2>
                <x-status-badge :status="$pengajuanSewa->status" />
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <dt class="text-neutral-500">Kamar</dt>
                    <dd class="font-medium text-neutral-900">{{ $pengajuanSewa->unit->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-neutral-500">Properti</dt>
                    <dd class="font-medium text-neutral-900">{{ $pengajuanSewa->unit->properti->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-neutral-500">Penyewa</dt>
                    <dd class="font-medium text-neutral-900">{{ $pengajuanSewa->penyewa->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-neutral-500">Diajukan pada</dt>
                    <dd class="font-medium text-neutral-900">{{ $pengajuanSewa->created_at->translatedFormat('d M Y H:i') }}</dd>
                </div>
            </dl>

            @if ($pengajuanSewa->message)
                <div class="mt-4 pt-4 border-t border-neutral-100">
                    <dt class="text-neutral-500 text-sm">Pesan dari Penyewa</dt>
                    <dd class="mt-1 text-neutral-900">{{ $pengajuanSewa->message }}</dd>
                </div>
            @endif

            @if ($pengajuanSewa->status === 'ditolak' && $pengajuanSewa->rejection_reason)
                <div class="mt-4 pt-4 border-t border-neutral-100">
                    <dt class="text-danger text-sm font-medium">Alasan Penolakan</dt>
                    <dd class="mt-1 text-neutral-900">{{ $pengajuanSewa->rejection_reason }}</dd>
                </div>
            @endif

            @if ($isOwnerView && $pengajuanSewa->status === 'menunggu_pembayaran')
                <div class="mt-5 pt-5 border-t border-neutral-100">
                    <p class="text-sm text-amber-700 mb-3">Menunggu penyewa mengirim bukti pembayaran. Status sewa tidak dapat diaktifkan sebelum pembayaran diverifikasi.</p>
                    <a href="{{ route('kelola.pembayaran.create', $pengajuanSewa) }}" class="inline-block text-sm font-semibold text-primary hover:underline">Catat pembayaran yang diterima langsung →</a>
                </div>
            @endif
            @if (!$isOwnerView && auth()->user()->isPenyewa() && $pengajuanSewa->status === 'menunggu_pembayaran')
                <div class="mt-5 pt-5 border-t border-neutral-100">
                    <p class="text-sm text-neutral-600 mb-3">Pengajuan disetujui. Silakan selesaikan pembayaran dan unggah bukti transfer.</p>
                    <a href="{{ route('pembayaran.submit-form', $pengajuanSewa) }}" class="inline-block bg-primary text-white text-sm font-semibold rounded-lg px-5 py-3">Bayar sekarang →</a>
                </div>
            @endif
        </div>

        @if ($isOwnerView)
            <div class="bg-white rounded-xl border border-neutral-100 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-neutral-900 mb-4">Perbarui Status</h2>

                @if (in_array($pengajuanSewa->status, ['selesai', 'ditolak', 'dibatalkan']))
                    <p class="text-sm text-neutral-500">Status pengajuan ini sudah final dan tidak dapat diubah lagi.</p>
                @else
                    <div class="flex flex-wrap gap-3">
                        @php
                            $nextStatusMap = [
                                'diajukan' => 'ditinjau',
                                'ditinjau' => 'disetujui',
                                'disetujui' => 'menunggu_pembayaran',
                                'aktif' => 'selesai',
                            ];
                            $nextLabelMap = [
                                'ditinjau' => 'Tandai Ditinjau',
                                'disetujui' => 'Setujui',
                                'menunggu_pembayaran' => 'Tandai Menunggu Pembayaran',
                                'selesai' => 'Tandai Selesai',
                            ];
                            $nextStatus = $nextStatusMap[$pengajuanSewa->status] ?? null;
                        @endphp

                        @if ($pengajuanSewa->status === 'menunggu_pembayaran')
                            <p class="text-sm text-amber-700">Menunggu penyewa menyelesaikan pembayaran. Setelah bukti diverifikasi, sistem otomatis mengaktifkan sewa.</p>
                        @endif

                        @if ($nextStatus === 'disetujui')
                            <form method="POST" action="{{ route('pengajuan-sewa.update-status', $pengajuanSewa) }}" class="flex flex-wrap items-end gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="disetujui">
                                <div>
                                    <label for="tanggal_mulai" class="block text-xs font-medium text-neutral-900 mb-1">Tanggal Mulai</label>
                                    <input type="date" id="tanggal_mulai" name="tanggal_mulai" required class="rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
                                </div>
                                <div>
                                    <label for="tanggal_selesai" class="block text-xs font-medium text-neutral-900 mb-1">Tanggal Selesai</label>
                                    <input type="date" id="tanggal_selesai" name="tanggal_selesai" required class="rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
                                </div>
                                <button type="submit" class="bg-primary hover:bg-primary-light text-white text-sm font-semibold rounded-md px-5 py-2.5 min-h-[44px]">
                                    Setujui
                                </button>
                            </form>
                        @elseif ($nextStatus)
                            <form method="POST" action="{{ route('pengajuan-sewa.update-status', $pengajuanSewa) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="{{ $nextStatus }}">
                                <button type="submit" class="bg-primary hover:bg-primary-light text-white text-sm font-semibold rounded-md px-5 py-2.5 min-h-[44px]">
                                    {{ $nextLabelMap[$nextStatus] }}
                                </button>
                            </form>
                        @endif

                        @if (in_array($pengajuanSewa->status, ['diajukan', 'ditinjau']))
                            <div x-data="{ showReject: false }">
                                <button type="button" @click="showReject = true" x-show="!showReject" class="border border-danger text-danger hover:bg-danger/5 text-sm font-semibold rounded-md px-5 py-2.5 min-h-[44px]">
                                    Tolak Pengajuan
                                </button>
                                <form x-show="showReject" x-cloak method="POST" action="{{ route('pengajuan-sewa.update-status', $pengajuanSewa) }}" class="flex flex-col gap-2 min-w-[280px]">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="ditolak">
                                    <label for="rejection_reason" class="text-sm font-medium text-neutral-900">Alasan Penolakan</label>
                                    <textarea id="rejection_reason" name="rejection_reason" rows="2" class="w-full rounded-md border-neutral-100 focus:border-danger focus:ring-danger text-sm" required>{{ old('rejection_reason') }}</textarea>
                                    @error('rejection_reason')
                                        <p class="text-sm text-danger">{{ $message }}</p>
                                    @enderror
                                    <button type="submit" class="bg-danger hover:opacity-90 text-white text-sm font-semibold rounded-md px-5 py-2.5 min-h-[44px]">
                                        Kirim Penolakan
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        @endif

        <a href="{{ $isOwnerView ? (auth()->user()->isAdmin() ? route('dashboard-admin.pengajuan-sewa.index') : route('dashboard-pemilik.pengajuan-sewa.index')) : route('pengajuan-sewa.index') }}" class="inline-block text-sm font-medium text-neutral-500 hover:text-neutral-900">
            &larr; Kembali ke daftar
        </a>
    </div>
</x-app-layout>
