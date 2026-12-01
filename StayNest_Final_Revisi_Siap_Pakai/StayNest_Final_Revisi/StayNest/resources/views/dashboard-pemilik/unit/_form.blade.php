@php
    $unit = $unit ?? null;
    $selectedFacilities = collect(old('facilities', $unit ? $unit->facilities->pluck('id')->all() : []))->map(fn($id) => (string) $id);
@endphp

<div>
    <label for="name" class="block text-sm font-medium text-neutral-900 mb-1">Nama Kamar <span class="text-danger">*</span></label>
    <input type="text" id="name" name="name" value="{{ old('name', $unit->name ?? '') }}" required
        class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm" placeholder="mis. Kamar 1">
    @error('name')
        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="description" class="block text-sm font-medium text-neutral-900 mb-1">Deskripsi</label>
    <textarea id="description" name="description" rows="3"
        class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">{{ old('description', $unit->description ?? '') }}</textarea>
    @error('description')
        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
    @enderror
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label for="price" class="block text-sm font-medium text-neutral-900 mb-1">Harga (Rp) <span class="text-danger">*</span></label>
        <input type="number" id="price" name="price" min="1" step="0.01" value="{{ old('price', $unit->price ?? '') }}" required
            class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
        @error('price')
            <p class="mt-1 text-sm text-danger">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label for="price_unit" class="block text-sm font-medium text-neutral-900 mb-1">Satuan Harga <span class="text-danger">*</span></label>
        <select id="price_unit" name="price_unit" required class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
            <option value="bulan" @selected(old('price_unit', $unit->price_unit ?? 'bulan') === 'bulan')>Per Bulan</option>
            <option value="tahun" @selected(old('price_unit', $unit->price_unit ?? '') === 'tahun')>Per Tahun</option>
        </select>
        @error('price_unit')
            <p class="mt-1 text-sm text-danger">{{ $message }}</p>
        @enderror
    </div>
</div>

<div>
    <label for="room_size" class="block text-sm font-medium text-neutral-900 mb-1">Ukuran Kamar</label>
    <input type="text" id="room_size" name="room_size" value="{{ old('room_size', $unit->room_size ?? '') }}" placeholder="mis. 3x4 m"
        class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
    @error('room_size')
        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
    @enderror
</div>

@if ($unit)
    <div>
        <label for="status" class="block text-sm font-medium text-neutral-900 mb-1">Status Ketersediaan</label>
        <select id="status" name="status" class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
            <option value="tersedia" @selected(old('status', $unit->status) === 'tersedia')>Tersedia</option>
            <option value="tidak_tersedia" @selected(old('status', $unit->status) === 'tidak_tersedia')>Tidak Tersedia</option>
        </select>
        @error('status')
            <p class="mt-1 text-sm text-danger">{{ $message }}</p>
        @enderror
    </div>
@endif

<div>
    <span class="block text-sm font-medium text-neutral-900 mb-2">Fasilitas</span>
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
        @foreach ($facilities as $facility)
            <label for="facility-{{ $facility->id }}" class="flex items-center gap-2 text-sm text-neutral-900">
                <input type="checkbox" id="facility-{{ $facility->id }}" name="facilities[]" value="{{ $facility->id }}"
                    @checked($selectedFacilities->contains((string) $facility->id))
                    class="rounded border-neutral-100 text-primary focus:ring-primary">
                {{ $facility->name }}
            </label>
        @endforeach
    </div>
    @error('facilities')
        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="photos" class="block text-sm font-medium text-neutral-900 mb-1">Foto Kamar</label>
    <input type="file" id="photos" name="photos[]" multiple accept="image/jpeg,image/jpg,image/png"
        class="w-full text-sm text-neutral-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:bg-neutral-100 file:text-neutral-900 file:text-sm file:font-medium hover:file:bg-neutral-100/70">
    <p class="text-xs text-neutral-500 mt-1">Format JPG/JPEG/PNG, bisa pilih lebih dari satu.</p>
    @error('photos.*')
        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
    @enderror

    @if ($unit && $unit->photos->isNotEmpty())
        <div class="flex flex-wrap gap-2 mt-3">
            @foreach ($unit->photos as $photo)
                <img src="{{ asset('storage/' . $photo->photo_url) }}" alt="Foto {{ $unit->name }}" class="h-16 w-20 object-cover rounded-md border border-neutral-100">
            @endforeach
        </div>
    @endif
</div>
