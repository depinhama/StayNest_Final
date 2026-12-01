<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-neutral-900">Detail Penyewa</h1>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="bg-white rounded-xl border border-neutral-100 shadow-sm p-6">
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <dt class="text-neutral-500">Nama</dt>
                    <dd class="font-medium text-neutral-900">{{ $penyewa->name }}</dd>
                </div>
                <div>
                    <dt class="text-neutral-500">Email</dt>
                    <dd class="font-medium text-neutral-900">{{ $penyewa->email }}</dd>
                </div>
                <div>
                    <dt class="text-neutral-500">Telepon</dt>
                    <dd class="font-medium text-neutral-900">{{ $penyewa->phone ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-neutral-500">Terdaftar sejak</dt>
                    <dd class="font-medium text-neutral-900">{{ $penyewa->created_at->translatedFormat('d M Y') }}</dd>
                </div>
            </dl>
        </div>

        <div class="bg-white rounded-xl border border-neutral-100 shadow-sm p-6">
            <h2 class="text-lg font-semibold text-neutral-900 mb-4">Riwayat Pengajuan Sewa</h2>
            @if ($penyewa->pengajuanSewaSebagaiPenyewa->isEmpty())
                <p class="text-sm text-neutral-500">Belum ada riwayat pengajuan sewa.</p>
            @else
                <div class="divide-y divide-neutral-100">
                    @foreach ($penyewa->pengajuanSewaSebagaiPenyewa as $pengajuan)
                        <div class="py-3 flex items-center justify-between">
                            <div>
                                <p class="font-medium text-neutral-900">{{ $pengajuan->unit->name ?? '-' }} — {{ $pengajuan->unit->properti->name ?? '-' }}</p>
                                <p class="text-xs text-neutral-500">{{ $pengajuan->created_at->translatedFormat('d M Y') }}</p>
                            </div>
                            <x-status-badge :status="$pengajuan->status" />
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="bg-white rounded-xl border border-neutral-100 shadow-sm p-6">
            <h2 class="text-lg font-semibold text-neutral-900 mb-4">Riwayat Booking Survey</h2>
            @if ($penyewa->bookingSurveySebagaiPenyewa->isEmpty())
                <p class="text-sm text-neutral-500">Belum ada riwayat booking survey.</p>
            @else
                <div class="divide-y divide-neutral-100">
                    @foreach ($penyewa->bookingSurveySebagaiPenyewa as $booking)
                        <div class="py-3 flex items-center justify-between">
                            <div>
                                <p class="font-medium text-neutral-900">{{ $booking->unit->name ?? '-' }}</p>
                                <p class="text-xs text-neutral-500">{{ $booking->scheduled_at->translatedFormat('d M Y H:i') }}</p>
                            </div>
                            <x-status-badge :status="$booking->status" />
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <a href="{{ route('kelola.penyewa.index') }}" class="inline-block text-sm font-medium text-neutral-500 hover:text-neutral-900">
            &larr; Kembali ke daftar
        </a>
    </div>
</x-app-layout>
