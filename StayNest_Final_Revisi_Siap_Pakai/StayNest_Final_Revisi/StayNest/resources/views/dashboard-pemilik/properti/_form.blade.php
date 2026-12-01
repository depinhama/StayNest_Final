@php $properti = $properti ?? null; @endphp

<div>
    <label for="name" class="block text-sm font-medium text-neutral-900 mb-1">Nama Properti <span class="text-danger">*</span></label>
    <input type="text" id="name" name="name" value="{{ old('name', $properti->name ?? '') }}" required
        class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm" placeholder="mis. Kos Melati Jl. Mawar No. 5">
    @error('name')
        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="description" class="block text-sm font-medium text-neutral-900 mb-1">Deskripsi <span class="text-danger">*</span></label>
    <textarea id="description" name="description" rows="4" required
        class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">{{ old('description', $properti->description ?? '') }}</textarea>
    @error('description')
        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="address" class="block text-sm font-medium text-neutral-900 mb-1">Alamat <span class="text-danger">*</span></label>
    <input type="text" id="address" name="address" value="{{ old('address', $properti->address ?? '') }}" required
        class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
    @error('address')
        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="city" class="block text-sm font-medium text-neutral-900 mb-1">Kota <span class="text-danger">*</span></label>
    <input type="text" id="city" name="city" value="{{ old('city', $properti->city ?? '') }}" required
        class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
    @error('city')
        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="photos" class="block text-sm font-medium text-neutral-900 mb-1">Foto Gedung/Tampak Luar</label>
    <input type="file" id="photos" name="photos[]" multiple accept="image/jpeg,image/jpg,image/png"
        class="w-full text-sm text-neutral-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:bg-neutral-100 file:text-neutral-900 file:text-sm file:font-medium hover:file:bg-neutral-100/70">
    <p class="text-xs text-neutral-500 mt-1">Format JPG/JPEG/PNG, bisa pilih lebih dari satu.</p>
    @error('photos.*')
        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
    @enderror

    @if ($properti && $properti->photos->isNotEmpty())
        <div class="flex flex-wrap gap-2 mt-3">
            @foreach ($properti->photos as $photo)
                <img src="{{ asset('storage/' . $photo->photo_url) }}" alt="Foto {{ $properti->name }}" class="h-16 w-20 object-cover rounded-md border border-neutral-100">
            @endforeach
        </div>
    @endif
</div>
