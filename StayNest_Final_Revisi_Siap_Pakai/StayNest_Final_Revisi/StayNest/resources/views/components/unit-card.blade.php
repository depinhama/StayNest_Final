@props(['unit'])

@php
    $location = $unit->properti->city ?? '';
@endphp


<a href="{{ route('unit.show', $unit) }}" class="group block bg-white rounded-xl border border-neutral-100 shadow-sm hover:shadow-md transition overflow-hidden">
    <div class="relative aspect-[4/3] w-full overflow-hidden bg-neutral-100">
        <x-unit-photo :unit="$unit" :alt="$unit->name . ' - ' . ($unit->properti->name ?? '') . ', ' . $location" class="w-full h-full group-hover:scale-105 transition-transform duration-300" />
        <div class="absolute top-2 left-2">
            <x-status-badge :status="$unit->status" />
        </div>
    </div>
    <div class="p-4">
        <p class="text-lg font-bold text-primary">
            Rp{{ number_format($unit->price, 0, ',', '.') }}
            <span class="text-xs font-normal text-neutral-500">/{{ $unit->price_unit }}</span>
        </p>
        <h3 class="mt-1 text-base font-semibold text-neutral-900 truncate">{{ $unit->name }}</h3>
        <p class="text-sm text-neutral-500 truncate">
            {{ $unit->properti->name ?? '-' }}
            @if($location)
                &middot; {{ $location }}
            @endif
        </p>
    </div>
</a>
