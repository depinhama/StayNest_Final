@props(['properti'])


@php
    $photo = $properti->photos->first();
    $photoPath = $photo
        ? public_path('storage/' . ltrim($photo->photo_url, '/'))
        : null;

    $demoPropertyNumber = (($properti->id - 1) % 11) + 1;

    $photoUrl = ($photo && $photoPath && is_file($photoPath))
        ? asset('storage/' . ltrim($photo->photo_url, '/'))
        : asset('storage/demo/properti/properti-' . $demoPropertyNumber . '.jpg');

    $unitsTotal = $properti->units_count ?? $properti->units->count();
    $unitsTersedia = $properti->units_tersedia_count ?? ($properti->relationLoaded('units') ? $properti->units->where('status', 'tersedia')->count() : null);
@endphp


<div class="bg-white rounded-xl border border-neutral-100 shadow-sm hover:shadow-md transition overflow-hidden">
    <div class="aspect-[4/3] w-full overflow-hidden bg-neutral-100">
        <img
            src="{{ $photoUrl }}"
            alt="{{ $properti->name }}, {{ $properti->city }}"
            class="w-full h-full object-cover"
            loading="lazy"
        >
    </div>
    <div class="p-4">
        <h3 class="text-base font-semibold text-neutral-900 truncate">{{ $properti->name }}</h3>
        <p class="text-sm text-neutral-500 truncate">{{ $properti->address }}, {{ $properti->city }}</p>
        <div class="mt-3 flex items-center justify-between text-sm">
            <span class="text-neutral-500">{{ $unitsTotal }} unit total</span>
            @if(!is_null($unitsTersedia))
                <span class="font-medium text-success">{{ $unitsTersedia }} tersedia</span>
            @endif
        </div>
        <div class="mt-4 flex gap-2">
            <a href="{{ route('dashboard-pemilik.properti.units.index', $properti) }}" class="flex-1 text-center text-sm font-medium bg-primary text-white rounded-md px-3 py-2 hover:bg-primary-light">
                Kelola Kamar
            </a>
            <a href="{{ route('dashboard-pemilik.properti.edit', $properti) }}" class="flex-1 text-center text-sm font-medium border border-neutral-100 text-neutral-900 rounded-md px-3 py-2 hover:bg-neutral-100">
                Edit
            </a>
        </div>
    </div>
</div>
