@php $pengeluaran = $pengeluaran ?? null; @endphp

<div>
    <label for="properti_id" class="block text-sm font-medium text-neutral-900 mb-1">Properti Terkait</label>
    <select id="properti_id" name="properti_id" class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
        <option value="">- Tidak terkait properti tertentu -</option>
        @foreach ($properti as $item)
            <option value="{{ $item->id }}" @selected(old('properti_id', $pengeluaran->properti_id ?? '') == $item->id)>{{ $item->name }}</option>
        @endforeach
    </select>
    @error('properti_id')
        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="kategori" class="block text-sm font-medium text-neutral-900 mb-1">Kategori <span class="text-danger">*</span></label>
    <input type="text" id="kategori" name="kategori" value="{{ old('kategori', $pengeluaran->kategori ?? '') }}" required
        class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm" placeholder="mis. Listrik, Perawatan, Gaji">
    @error('kategori')
        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="jumlah" class="block text-sm font-medium text-neutral-900 mb-1">Jumlah (Rp) <span class="text-danger">*</span></label>
    <input type="number" step="0.01" min="0.01" id="jumlah" name="jumlah" value="{{ old('jumlah', $pengeluaran->jumlah ?? '') }}" required
        class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
    @error('jumlah')
        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="tanggal" class="block text-sm font-medium text-neutral-900 mb-1">Tanggal <span class="text-danger">*</span></label>
    <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', isset($pengeluaran) ? $pengeluaran->tanggal->toDateString() : now()->toDateString()) }}" required
        class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
    @error('tanggal')
        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="keterangan" class="block text-sm font-medium text-neutral-900 mb-1">Keterangan</label>
    <textarea id="keterangan" name="keterangan" rows="3" class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">{{ old('keterangan', $pengeluaran->keterangan ?? '') }}</textarea>
    @error('keterangan')
        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
    @enderror
</div>
