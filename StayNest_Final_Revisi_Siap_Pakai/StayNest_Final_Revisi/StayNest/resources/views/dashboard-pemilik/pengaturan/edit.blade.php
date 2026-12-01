<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-neutral-900">Pengaturan Sistem</h1>
    </x-slot>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-xl border border-neutral-100 shadow-sm p-6">
            <form method="POST" enctype="multipart/form-data" action="{{ route('dashboard-pemilik.pengaturan.update') }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="nama_aplikasi" class="block text-sm font-medium text-neutral-900 mb-1">Nama Aplikasi <span class="text-danger">*</span></label>
                    <input type="text" id="nama_aplikasi" name="nama_aplikasi" value="{{ old('nama_aplikasi', $settings['nama_aplikasi']) }}" required
                        class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
                    @error('nama_aplikasi')
                        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="whatsapp_kontak" class="block text-sm font-medium text-neutral-900 mb-1">Nomor WhatsApp Kontak</label>
                    <input type="text" id="whatsapp_kontak" name="whatsapp_kontak" value="{{ old('whatsapp_kontak', $settings['whatsapp_kontak']) }}" placeholder="6281234567890"
                        class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
                    @error('whatsapp_kontak')
                        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="alamat_kontak" class="block text-sm font-medium text-neutral-900 mb-1">Alamat/Email Kontak</label>
                    <textarea id="alamat_kontak" name="alamat_kontak" rows="2" class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">{{ old('alamat_kontak', $settings['alamat_kontak']) }}</textarea>
                    @error('alamat_kontak')
                        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="biaya_admin_default" class="block text-sm font-medium text-neutral-900 mb-1">Biaya Admin Default (Rp)</label>
                    <input type="number" step="0.01" min="0" id="biaya_admin_default" name="biaya_admin_default" value="{{ old('biaya_admin_default', $settings['biaya_admin_default']) }}"
                        class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
                    @error('biaya_admin_default')
                        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="deposit_default" class="block text-sm font-medium text-neutral-900 mb-1">Deposit Default (Rp)</label>
                    <input type="number" step="0.01" min="0" id="deposit_default" name="deposit_default" value="{{ old('deposit_default', $settings['deposit_default']) }}"
                        class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
                    @error('deposit_default')
                        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                    @enderror
                </div>


                <div class="pt-5 mt-5 border-t border-neutral-200">
                    <h2 class="font-semibold text-neutral-900">Informasi pembayaran penyewa</h2>
                    <p class="text-sm text-neutral-500 mt-1">Informasi ini ditampilkan pada halaman pembayaran.</p>
                </div>
                <div>
                    <label for="nama_bank" class="block text-sm font-medium mb-1">Nama bank</label>
                    <input id="nama_bank" name="nama_bank" value="{{ old('nama_bank', $settings['nama_bank']) }}" placeholder="Contoh: BCA / BRI / BNI" class="w-full rounded-md border-neutral-300 text-sm">
                </div>
                <div>
                    <label for="nomor_rekening" class="block text-sm font-medium mb-1">Nomor rekening</label>
                    <input id="nomor_rekening" name="nomor_rekening" value="{{ old('nomor_rekening', $settings['nomor_rekening']) }}" class="w-full rounded-md border-neutral-300 text-sm">
                </div>
                <div>
                    <label for="nama_pemilik_rekening" class="block text-sm font-medium mb-1">Nama pemilik rekening</label>
                    <input id="nama_pemilik_rekening" name="nama_pemilik_rekening" value="{{ old('nama_pemilik_rekening', $settings['nama_pemilik_rekening']) }}" class="w-full rounded-md border-neutral-300 text-sm">
                </div>
                <div>
                    <label for="qris_image" class="block text-sm font-medium mb-1">Gambar QRIS (opsional)</label>
                    @if($settings['qris_image'])
                        <img src="{{ asset('storage/'.$settings['qris_image']) }}" alt="QRIS aktif" class="w-48 border rounded-lg p-2 mb-3">
                    @endif
                    <input id="qris_image" name="qris_image" type="file" accept="image/*" class="w-full text-sm border border-neutral-300 rounded-lg p-3">
                    <p class="text-xs text-neutral-500 mt-1">Unggah QRIS resmi milik penerima pembayaran, maksimal 5 MB.</p>
                    @error('qris_image')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="bg-primary hover:bg-primary-light text-white text-sm font-semibold rounded-md px-6 py-3 min-h-[44px]">
                    Simpan Pengaturan
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
