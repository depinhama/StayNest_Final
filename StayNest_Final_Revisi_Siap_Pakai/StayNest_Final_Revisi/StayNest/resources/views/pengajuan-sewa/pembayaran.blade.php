<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs uppercase tracking-[.18em] text-neutral-500">Tahap pembayaran</p>
            <h1 class="text-2xl font-semibold text-neutral-900">Selesaikan pembayaran sewa</h1>
        </div>
    </x-slot>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-9">
        <div class="border-b border-neutral-200 pb-6 mb-7">
            <p class="text-sm text-neutral-500">{{ $pengajuanSewa->unit->properti->name ?? 'Properti' }} · {{ $pengajuanSewa->unit->name }}</p>
            <p class="text-3xl font-semibold text-neutral-900 mt-2">Rp{{ number_format($pengajuanSewa->harga_sewa ?? $pengajuanSewa->unit->price, 0, ',', '.') }}</p>
            <p class="text-sm text-neutral-500 mt-1">Tagihan sesuai harga sewa yang disetujui pemilik.</p>
        </div>

        <div class="mb-8">
            <h2 class="font-semibold text-neutral-900 mb-3">Cara pembayaran</h2>
            <ol class="space-y-3 text-sm text-neutral-600 list-decimal pl-5">
                <li>Pilih metode transfer bank atau QRIS sesuai instruksi pembayaran dari pemilik.</li>
                <li>Lakukan pembayaran sebesar nominal tagihan.</li>
                <li>Unggah foto atau tangkapan layar bukti pembayaran yang jelas.</li>
                <li>Tunggu admin/pemilik memeriksa bukti. Sewa aktif setelah pembayaran diverifikasi.</li>
            </ol>
            <p class="text-xs text-amber-700 bg-amber-50 px-4 py-3 mt-4 rounded-lg">Catatan: halaman ini mencatat pembayaran dan bukti transfer. QRIS dinamis/otomatis memerlukan konfigurasi payment gateway milik pengelola.</p>
        </div>


        <div class="border-y border-neutral-200 py-6 my-7 space-y-5">
            <div>
                <h2 class="font-semibold text-neutral-900 mb-2">Transfer bank</h2>
                @if(\App\Models\Setting::get('nomor_rekening'))
                    <p class="text-sm text-neutral-600">{{ \App\Models\Setting::get('nama_bank', 'Bank') }}</p>
                    <p class="text-xl font-semibold tracking-wide">{{ \App\Models\Setting::get('nomor_rekening') }}</p>
                    <p class="text-sm text-neutral-500">a.n. {{ \App\Models\Setting::get('nama_pemilik_rekening', '-') }}</p>
                @else
                    <p class="text-sm text-amber-700">Informasi rekening belum diatur oleh pemilik. Hubungi pengelola sebelum transfer.</p>
                @endif
            </div>
            @if(\App\Models\Setting::get('qris_image'))
                <div>
                    <h2 class="font-semibold text-neutral-900 mb-2">QRIS</h2>
                    <img src="{{ asset('storage/'.\App\Models\Setting::get('qris_image')) }}" alt="QRIS pembayaran" class="w-56 border border-neutral-200 rounded-lg p-2">
                </div>
            @endif
        </div>

        <form method="POST" enctype="multipart/form-data" action="{{ route('pembayaran.submit', $pengajuanSewa) }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-2" for="metode_pembayaran">Metode pembayaran</label>
                <select id="metode_pembayaran" name="metode_pembayaran" required class="w-full rounded-lg border-neutral-300 text-sm">
                    <option value="">Pilih metode</option>
                    <option value="transfer_bank" @selected(old('metode_pembayaran')==='transfer_bank')>Transfer bank</option>
                    <option value="qris" @selected(old('metode_pembayaran')==='qris')>QRIS</option>
                </select>
                @error('metode_pembayaran')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-2" for="bukti_pembayaran">Bukti pembayaran</label>
                <input id="bukti_pembayaran" name="bukti_pembayaran" type="file" accept="image/*" required class="w-full text-sm border border-neutral-300 rounded-lg p-3">
                <p class="text-xs text-neutral-500 mt-1">Format JPG, PNG, WEBP. Maksimal 5 MB.</p>
                @error('bukti_pembayaran')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-2" for="catatan">Catatan (opsional)</label>
                <textarea id="catatan" name="catatan" rows="3" class="w-full rounded-lg border-neutral-300 text-sm">{{ old('catatan') }}</textarea>
            </div>
            <div class="flex items-center gap-4 pt-2">
                <button class="bg-primary text-white px-6 py-3 rounded-lg text-sm font-semibold hover:bg-primary-light">Kirim bukti pembayaran</button>
                <a href="{{ route('pengajuan-sewa.index') }}" class="text-sm text-neutral-500 hover:text-neutral-900">Kembali</a>
            </div>
        </form>
    </div>
</x-app-layout>
