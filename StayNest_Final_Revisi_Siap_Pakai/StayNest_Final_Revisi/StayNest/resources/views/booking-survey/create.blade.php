<x-app-layout>
    
@php
    $unitPhoto = $unit->photos->first();

    $unitPhotoUrl = asset('images/staynest-placeholder.svg');

    if ($unitPhoto) {
        $photoPath = public_path('storage/' . ltrim($unitPhoto->photo_url, '/'));

        if (is_file($photoPath)) {
            $unitPhotoUrl = asset('storage/' . ltrim($unitPhoto->photo_url, '/'));
        }
    }

    if (!$unitPhoto || !isset($photoPath) || !is_file($photoPath)) {
        $demoPhoto = 'demo/units/unit-' . (($unit->id % 16) + 1) . '.jpg';
        $demoPath = storage_path('app/public/' . $demoPhoto);

        if (is_file($demoPath)) {
            $unitPhotoUrl = asset('storage/' . $demoPhoto);
        }
    }
@endphp

    <x-slot name="header">
        <h1 class="text-2xl font-bold text-neutral-900">Booking Survey</h1>
    </x-slot>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-xl border border-neutral-100 shadow-sm p-6">
            <div class="flex items-center gap-4 mb-6 pb-6 border-b border-neutral-100">
                <div class="h-16 w-16 rounded-lg overflow-hidden bg-neutral-100 shrink-0">
                    <img
                        src="{{ $unitPhotoUrl }}"
                        alt="{{ $unit->name }} - {{ $unit->properti->city ?? '' }}"
                        class="w-full h-full object-cover"
                    >
                </div>
                <div>
                    <p class="font-semibold text-neutral-900">{{ $unit->name }}</p>
                    <p class="text-sm text-neutral-500">{{ $unit->properti->name }}, {{ $unit->properti->city }}</p>
                </div>
            </div>

            <p class="text-sm text-neutral-500 mb-4">Pilih tanggal dan waktu yang Anda inginkan untuk melihat unit ini secara langsung. Jadwal akan dikonfirmasi oleh pemilik.</p>

            <form method="POST" action="{{ route('booking-survey.store', $unit) }}" class="space-y-5">
                @csrf

                <div>
                    <label for="scheduled_at" class="block text-sm font-medium text-neutral-900 mb-1">Tanggal &amp; Waktu Survey</label>
                    <input
                        type="datetime-local"
                        id="scheduled_at"
                        name="scheduled_at"
                        value="{{ old('scheduled_at') }}"
                        min="{{ now()->format('Y-m-d\TH:i') }}"
                        required
                        class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm"
                    >
                    @error('scheduled_at')
                        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="bg-primary hover:bg-primary-light text-white text-sm font-semibold rounded-md px-6 py-3 min-h-[44px]">
                        Ajukan Jadwal
                    </button>
                    <a href="{{ route('unit.show', $unit) }}" class="text-sm font-medium text-neutral-500 hover:text-neutral-900 px-4 py-3">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
