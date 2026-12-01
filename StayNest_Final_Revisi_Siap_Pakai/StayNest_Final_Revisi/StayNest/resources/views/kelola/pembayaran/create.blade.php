<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-neutral-900">Catat Pembayaran</h1>
    </x-slot>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-xl border border-neutral-100 shadow-sm p-6 space-y-5">
            <div class="text-sm text-neutral-500">
                Pengajuan Sewa #{{ $pengajuanSewa->id }} — {{ $pengajuanSewa->unit->name ?? '-' }}
                ({{ $pengajuanSewa->unit->properti->name ?? '-' }}) atas nama {{ $pengajuanSewa->penyewa->name ?? '-' }}
            </div>

            <form method="POST" action="{{ route('kelola.pembayaran.store', $pengajuanSewa) }}" class="space-y-5">
                @csrf

                <div>
                    <label for="jumlah" class="block text-sm font-medium text-neutral-900 mb-1">Jumlah (Rp) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" min="0.01" id="jumlah" name="jumlah" value="{{ old('jumlah') }}" required
                        class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
                    @error('jumlah')
                        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tanggal_bayar" class="block text-sm font-medium text-neutral-900 mb-1">Tanggal Bayar <span class="text-danger">*</span></label>
                    <input type="date" id="tanggal_bayar" name="tanggal_bayar" value="{{ old('tanggal_bayar', now()->toDateString()) }}" required
                        class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
                    @error('tanggal_bayar')
                        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="metode_pembayaran" class="block text-sm font-medium text-neutral-900 mb-1">Metode Pembayaran</label>
                    <input type="text" id="metode_pembayaran" name="metode_pembayaran" value="{{ old('metode_pembayaran') }}" placeholder="mis. Transfer Bank, Tunai"
                        class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
                    @error('metode_pembayaran')
                        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="catatan" class="block text-sm font-medium text-neutral-900 mb-1">Catatan</label>
                    <textarea id="catatan" name="catatan" rows="3" class="w-full rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">{{ old('catatan') }}</textarea>
                    @error('catatan')
                        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="bg-primary hover:bg-primary-light text-white text-sm font-semibold rounded-md px-6 py-3 min-h-[44px]">
                        Simpan Pembayaran
                    </button>
                    <a href="{{ route('pengajuan-sewa.show', $pengajuanSewa) }}" class="text-sm font-medium text-neutral-500 hover:text-neutral-900 px-4 py-3">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
