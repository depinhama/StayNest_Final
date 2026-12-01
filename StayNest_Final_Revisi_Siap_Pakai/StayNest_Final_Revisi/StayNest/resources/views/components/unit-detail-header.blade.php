
@props(['unit'])

@php
    // Ambil foto asli yang file-nya benar-benar tersedia.
    $photos = $unit->photos
        ->filter(function ($photo) {
            return is_file(
                public_path('storage/' . ltrim($photo->photo_url, '/'))
            );
        })
        ->map(function ($photo) {
            return asset('storage/' . ltrim($photo->photo_url, '/'));
        })
        ->values()
        ->all();

    // Tambahkan foto demo jika foto asli kurang dari 4.
    $demoPhotos = [];

    for ($i = 1; $i <= 16; $i++) {
        $demoPath = storage_path(
            'app/public/demo/units/unit-' . $i . '.jpg'
        );

        if (is_file($demoPath)) {
            $demoPhotos[] = asset(
                'storage/demo/units/unit-' . $i . '.jpg'
            );
        }
    }

    foreach ($demoPhotos as $demoPhoto) {
        if (count($photos) >= 4) {
            break;
        }

        if (!in_array($demoPhoto, $photos, true)) {
            $photos[] = $demoPhoto;
        }
    }

    // Gunakan placeholder jika tidak ada foto yang tersedia.
    if (empty($photos)) {
        $photos = [asset('images/staynest-placeholder.svg')];
    }

    // Siapkan URL tombol berdasarkan ID unit.
    $sewaUrl = route('pengajuan-sewa.create', [
        'unit' => $unit->id,
    ]);

    $bookingUrl = route('booking-survey.create', [
        'unit' => $unit->id,
    ]);

    $loginUrl = route('login');
@endphp

<div class="bg-white rounded-xl border border-neutral-100 shadow-sm overflow-hidden">
    <div class="grid lg:grid-cols-5 gap-0">

        <!-- Galeri Foto -->
        <div
            class="lg:col-span-3"
            x-data="{
                active: 0,
                photos: {{ \Illuminate\Support\Js::from($photos) }}
            }"
        >
            <!-- Foto utama -->
            <div class="relative aspect-[4/3] w-full bg-neutral-100 overflow-hidden">

                <template x-for="(photo, i) in photos" :key="photo">
                    <img
                        :src="photo"
                        x-show="active === i"
                        x-cloak
                        alt="{{ $unit->name }} - {{ $unit->properti->name ?? '' }}"
                        class="absolute inset-0 w-full h-full object-cover"
                    >
                </template>

                <!-- Tombol foto sebelumnya -->
                <button
                    type="button"
                    x-show="photos.length > 1"
                    @click="active = (active - 1 + photos.length) % photos.length"
                    class="absolute left-3 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white/90 hover:bg-white shadow flex items-center justify-center"
                    aria-label="Foto sebelumnya"
                >
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 18l-6-6 6-6" />
                    </svg>
                </button>

                <!-- Tombol foto berikutnya -->
                <button
                    type="button"
                    x-show="photos.length > 1"
                    @click="active = (active + 1) % photos.length"
                    class="absolute right-3 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white/90 hover:bg-white shadow flex items-center justify-center"
                    aria-label="Foto berikutnya"
                >
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 18l6-6-6-6" />
                    </svg>
                </button>

                <!-- Nomor foto -->
                <div
                    x-show="photos.length > 1"
                    class="absolute bottom-3 right-3 z-10 px-3 py-1 rounded-full bg-black/60 text-white text-xs"
                >
                    <span x-text="active + 1"></span>
                    /
                    <span x-text="photos.length"></span>
                </div>
            </div>

            <!-- Thumbnail -->
            <template x-if="photos.length > 1">
                <div class="flex gap-2 p-3 overflow-x-auto">
                    <template x-for="(photo, i) in photos" :key="photo">
                        <button
                            type="button"
                            @click="active = i"
                            :class="active === i
                                ? 'ring-2 ring-primary'
                                : 'ring-1 ring-neutral-200'"
                            class="shrink-0 h-16 w-20 rounded-md overflow-hidden"
                            :aria-label="'Lihat foto ' + (i + 1)"
                        >
                            <img
                                :src="photo"
                                class="w-full h-full object-cover"
                                alt=""
                            >
                        </button>
                    </template>
                </div>
            </template>
        </div>

        <!-- Informasi Unit -->
        <div class="lg:col-span-2 p-5 sm:p-6 flex flex-col">

            <p class="text-sm text-neutral-500">
                Bagian dari
                <a
                    href="{{ route('unit.index', ['city' => $unit->properti->city ?? null]) }}"
                    class="text-primary font-medium hover:underline"
                >
                    {{ $unit->properti->name ?? '-' }}
                </a>
            </p>

            <h1 class="mt-1 text-2xl sm:text-3xl font-bold text-neutral-900">
                {{ $unit->name }}
            </h1>

            <p class="mt-2 text-2xl font-bold text-primary">
                Rp{{ number_format($unit->price, 0, ',', '.') }}
                <span class="text-sm font-normal text-neutral-500">
                    /{{ $unit->price_unit }}
                </span>
            </p>

            <p class="mt-2 flex items-center gap-1.5 text-neutral-500 text-sm">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-4 w-4 shrink-0"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>

                <span>
                    {{ $unit->properti->address ?? '' }},
                    {{ $unit->properti->city ?? '' }}
                </span>
            </p>

            <div class="mt-3">
                <x-status-badge :status="$unit->status" />
            </div>

            <!-- Tombol Desktop -->
            <div class="hidden lg:flex flex-col gap-2 mt-6">
                @if ($unit->status === 'tersedia')
                    <a
                        href="{{ auth()->check() ? $sewaUrl : $loginUrl }}"
                        class="text-center bg-primary hover:bg-primary-light text-white text-sm font-semibold rounded-md px-4 py-3 min-h-[44px] flex items-center justify-center"
                    >
                        Ajukan Sewa
                    </a>

                    <a
                        href="{{ auth()->check() ? $bookingUrl : $loginUrl }}"
                        class="text-center border border-primary text-primary hover:bg-primary/5 text-sm font-semibold rounded-md px-4 py-3 min-h-[44px] flex items-center justify-center"
                    >
                        Booking Survey
                    </a>
                @endif

                <x-whatsapp-button :unit="$unit" />
            </div>
        </div>
    </div>
</div>

<!-- Tombol Mobile -->
<div class="lg:hidden fixed bottom-0 left-0 right-0 z-40 bg-white border-t border-neutral-100 p-3 flex gap-2">
    @if ($unit->status === 'tersedia')
        <a
            href="{{ auth()->check() ? $sewaUrl : $loginUrl }}"
            class="flex-1 text-center bg-primary hover:bg-primary-light text-white text-xs sm:text-sm font-semibold rounded-md px-2 py-3 min-h-[44px] flex items-center justify-center"
        >
            Ajukan Sewa
        </a>

        <a
            href="{{ auth()->check() ? $bookingUrl : $loginUrl }}"
            class="flex-1 text-center border border-primary text-primary hover:bg-primary/5 text-xs sm:text-sm font-semibold rounded-md px-2 py-3 min-h-[44px] flex items-center justify-center"
        >
            Booking Survey
        </a>
    @endif

    <x-whatsapp-button
        :unit="$unit"
        class="flex-1 !px-2 text-xs sm:text-sm"
    />
</div>

<div class="lg:hidden h-20"></div>
