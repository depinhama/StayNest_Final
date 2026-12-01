<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-neutral-900">Detail Booking Survey</h1>
    </x-slot>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="rounded-xl border border-neutral-200 bg-white p-6 shadow-sm space-y-5">
            @php
    $detailSurveyUnit = $bookingSurvey->unit;
    $detailSurveyPhoto = $detailSurveyUnit?->photos?->first();
    $detailSurveyPhotoUrl = asset('images/staynest-placeholder.svg');

    if ($detailSurveyPhoto) {
        $detailSurveyPhotoPath = public_path('storage/' . ltrim($detailSurveyPhoto->photo_url, '/'));
        if (is_file($detailSurveyPhotoPath)) {
            $detailSurveyPhotoUrl = asset('storage/' . ltrim($detailSurveyPhoto->photo_url, '/'));
        }
    }

    if (!$detailSurveyPhoto || !isset($detailSurveyPhotoPath) || !is_file($detailSurveyPhotoPath)) {
        $detailSurveyDemoPhoto = 'demo/units/unit-' . ((($detailSurveyUnit?->id ?? 0) % 16) + 1) . '.jpg';
        $detailSurveyDemoPath = storage_path('app/public/' . $detailSurveyDemoPhoto);
        if (is_file($detailSurveyDemoPath)) {
            $detailSurveyPhotoUrl = asset('storage/' . $detailSurveyDemoPhoto);
        }
    }
@endphp
            <img
                src="{{ $detailSurveyPhotoUrl }}"
                alt="Foto {{ $bookingSurvey->unit->name ?? 'unit survey' }}"
                class="w-full h-64 sm:h-80 rounded-xl object-cover bg-neutral-100"
            >

            @if (session('success'))
                <p class="rounded-lg bg-green-50 border border-green-200 p-3 text-sm text-green-800">
                    {{ session('success') }}
                </p>
            @endif

            <div class="flex items-start justify-between gap-4 border-b border-neutral-200 pb-4">
                <div>
                    <h2 class="text-lg font-semibold">{{ $bookingSurvey->unit->name ?? 'Unit' }}</h2>
                    <p class="text-sm text-neutral-500">
                        {{ $bookingSurvey->unit->properti->name ?? '-' }} · {{ $bookingSurvey->unit->properti->city ?? '-' }}
                    </p>
                </div>
                <x-status-badge :status="$bookingSurvey->status" />
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="rounded-lg bg-neutral-50 p-4">
                    <p class="text-xs text-neutral-500">Jadwal survey</p>
                    <p class="mt-1 font-medium">{{ $bookingSurvey->scheduled_at->translatedFormat('d F Y, H:i') }}</p>
                </div>
                <div class="rounded-lg bg-neutral-50 p-4">
                    <p class="text-xs text-neutral-500">Pemilik</p>
                    <p class="mt-1 font-medium">{{ $bookingSurvey->owner->name ?? '-' }}</p>
                </div>
            </div>

            @if ($bookingSurvey->status === 'diajukan')
                <form
                    method="POST"
                    action="{{ route('booking-survey.cancel', $bookingSurvey) }}"
                    onsubmit="return confirm('Batalkan booking survey ini?')"
                >
                    @csrf
                    @method('PATCH')
                    <button class="rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700" type="submit">
                        Batalkan Booking
                    </button>
                </form>
            @endif

            <a href="{{ route('booking-survey.index') }}" class="inline-flex text-sm font-semibold text-primary hover:underline">
                ← Kembali ke riwayat
            </a>
        </div>
    </div>
</x-app-layout>
