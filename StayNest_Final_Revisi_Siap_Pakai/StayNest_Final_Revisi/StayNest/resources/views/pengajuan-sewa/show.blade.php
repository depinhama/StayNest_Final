<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-neutral-900">Detail Pengajuan Sewa</h1>
    </x-slot>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="rounded-xl border border-neutral-200 bg-white p-6 shadow-sm space-y-5">
            @php
    $detailSewaUnit = $pengajuanSewa->unit;
    $detailSewaPhoto = $detailSewaUnit?->photos?->first();
    $detailSewaPhotoUrl = asset('images/staynest-placeholder.svg');

    if ($detailSewaPhoto) {
        $detailSewaPhotoPath = public_path('storage/' . ltrim($detailSewaPhoto->photo_url, '/'));
        if (is_file($detailSewaPhotoPath)) {
            $detailSewaPhotoUrl = asset('storage/' . ltrim($detailSewaPhoto->photo_url, '/'));
        }
    }

    if (!$detailSewaPhoto || !isset($detailSewaPhotoPath) || !is_file($detailSewaPhotoPath)) {
        $detailSewaDemoPhoto = 'demo/units/unit-' . ((($detailSewaUnit?->id ?? 0) % 16) + 1) . '.jpg';
        $detailSewaDemoPath = storage_path('app/public/' . $detailSewaDemoPhoto);
        if (is_file($detailSewaDemoPath)) {
            $detailSewaPhotoUrl = asset('storage/' . $detailSewaDemoPhoto);
        }
    }
@endphp
            <img
                src="{{ $detailSewaPhotoUrl }}"
                alt="Foto {{ $pengajuanSewa->unit->name ?? 'unit sewa' }}"
                class="w-full h-64 sm:h-80 rounded-xl object-cover bg-neutral-100"
            >

            @if (session('success'))
                <p class="rounded-lg bg-green-50 border border-green-200 p-3 text-sm text-green-800">
                    {{ session('success') }}
                </p>
            @endif

            <div class="flex items-start justify-between gap-4 border-b border-neutral-200 pb-4">
                <div>
                    <h2 class="text-lg font-semibold">{{ $pengajuanSewa->unit->name ?? 'Unit' }}</h2>
                    <p class="text-sm text-neutral-500">
                        {{ $pengajuanSewa->unit->properti->name ?? '-' }} · {{ $pengajuanSewa->unit->properti->city ?? '-' }}
                    </p>
                </div>
                <x-status-badge :status="$pengajuanSewa->status" />
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="rounded-lg bg-neutral-50 p-4">
                    <p class="text-xs text-neutral-500">Tanggal pengajuan</p>
                    <p class="mt-1 font-medium">{{ $pengajuanSewa->created_at->translatedFormat('d F Y') }}</p>
                </div>
                <div class="rounded-lg bg-neutral-50 p-4">
                    <p class="text-xs text-neutral-500">Pemilik</p>
                    <p class="mt-1 font-medium">{{ $pengajuanSewa->owner->name ?? '-' }}</p>
                </div>
            </div>
            @if ($pengajuanSewa->message)
                <div>
                    <p class="text-sm font-medium">Pesan untuk pemilik</p>
                    <p class="mt-1 text-sm text-neutral-600 whitespace-pre-line">{{ $pengajuanSewa->message }}</p>
                </div>
            @endif

            @if ($pengajuanSewa->rejection_reason)
                <div class="rounded-lg border border-red-200 bg-red-50 p-4">
                    <p class="text-sm font-semibold text-red-800">Alasan penolakan</p>
                    <p class="mt-1 text-sm text-red-700">{{ $pengajuanSewa->rejection_reason }}</p>
                </div>
            @endif

            @if (in_array($pengajuanSewa->status, ['diajukan', 'ditinjau'], true))
                <form
                    method="POST"
                    action="{{ route('pengajuan-sewa.cancel', $pengajuanSewa) }}"
                    onsubmit="return confirm('Batalkan pengajuan sewa ini?')"
                >
                    @csrf
                    @method('PATCH')
                    <button class="rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700" type="submit">
                        Batalkan Pengajuan
                    </button>
                </form>
            @endif

            <a href="{{ route('pengajuan-sewa.index') }}" class="inline-flex text-sm font-semibold text-primary hover:underline">
                ← Kembali ke riwayat
            </a>
        </div>
    </div>
</x-app-layout>
