@props(['unit', 'alt' => null])

@php
    $photoPath = $unit?->photos?->first()?->photo_url;
    $photoUrl = asset('images/staynest-placeholder.svg');

    if ($photoPath) {
        $normalizedPhotoPath = ltrim($photoPath, '/');
        $publicStoragePath = public_path('storage/' . $normalizedPhotoPath);

        if (is_file($publicStoragePath)) {
            $photoUrl = asset('storage/' . $normalizedPhotoPath);
        } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($normalizedPhotoPath)) {
            $photoUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($normalizedPhotoPath);
        }
    }

    if ($photoUrl === asset('images/staynest-placeholder.svg') && $unit?->id) {
        $demoNumber = (($unit->id - 1) % 16) + 1;
        $demoPhoto = 'demo/units/unit-' . $demoNumber . '.jpg';

        if (is_file(public_path('storage/' . $demoPhoto))) {
            $photoUrl = asset('storage/' . $demoPhoto);
        }
    }
@endphp

<img
    src="{{ $photoUrl }}"
    alt="{{ $alt ?? ($unit?->name ? 'Foto ' . $unit->name : 'Foto kontrakan') }}"
    loading="lazy"
    {{ $attributes->merge(['class' => 'bg-neutral-100 object-cover']) }}
>
