@props(['facilities', 'idPrefix' => 'desktop'])

@php
    $selectedFacilities = collect((array) request('facilities', []))->map(fn($id) => (string) $id);
@endphp

<form method="GET" action="{{ route('unit.index') }}" class="space-y-6">
    <div>
        <h3 class="text-sm font-semibold text-neutral-900 mb-3">Rentang Harga</h3>
        <div class="grid grid-cols-2 gap-2">
            <div>
                <label for="{{ $idPrefix }}-price-min" class="block text-xs text-neutral-500 mb-1">Minimum</label>
                <input type="number" min="0" id="{{ $idPrefix }}-price-min" name="price_min" value="{{ request('price_min') }}"
                    class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm" placeholder="Rp 0">
            </div>
            <div>
                <label for="{{ $idPrefix }}-price-max" class="block text-xs text-neutral-500 mb-1">Maksimum</label>
                <input type="number" min="0" id="{{ $idPrefix }}-price-max" name="price_max" value="{{ request('price_max') }}"
                    class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm" placeholder="Rp 5.000.000">
            </div>
        </div>
    </div>

    <div>
        <label for="{{ $idPrefix }}-city" class="block text-sm font-semibold text-neutral-900 mb-2">Kota</label>
        <input type="text" id="{{ $idPrefix }}-city" name="city" value="{{ request('city') }}"
            class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm" placeholder="mis. Bandung">
    </div>

    <div>
        <h3 class="text-sm font-semibold text-neutral-900 mb-3">Fasilitas</h3>
        <div class="space-y-2 max-h-52 overflow-y-auto pr-1">
            @foreach ($facilities as $facility)
                <label for="{{ $idPrefix }}-facility-{{ $facility->id }}" class="flex items-center gap-2 text-sm text-neutral-900">
                    <input type="checkbox" id="{{ $idPrefix }}-facility-{{ $facility->id }}" name="facilities[]" value="{{ $facility->id }}"
                        @checked($selectedFacilities->contains((string) $facility->id))
                        class="rounded border-neutral-100 text-primary focus:ring-primary">
                    {{ $facility->name }}
                </label>
            @endforeach
        </div>
    </div>

    <div class="flex gap-2">
        <button type="submit" class="flex-1 bg-primary hover:bg-primary-light text-white text-sm font-medium rounded-md px-4 py-2.5">
            Terapkan Filter
        </button>
        <a href="{{ route('unit.index') }}" class="text-sm font-medium text-neutral-500 hover:text-neutral-900 px-3 py-2.5">
            Reset
        </a>
    </div>
</form>
