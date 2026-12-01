<x-app-layout>
    <x-slot name="header">
        <p class="text-xs uppercase tracking-[.18em] text-neutral-500">Keuangan · Pemeriksaan</p>
        <h1 class="text-2xl font-semibold text-neutral-900">Detail pembayaran</h1>
    </x-slot>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-9">
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-neutral-200 pb-6 mb-6">
            <div>
                <p class="text-sm text-neutral-500">Nominal pembayaran</p>
                <p class="text-3xl font-semibold mt-1">Rp{{ number_format($pembayaran->jumlah, 0, ',', '.') }}</p>
                <p class="text-sm text-neutral-500 mt-2">
                    {{ $pembayaran->pengajuanSewa->unit->properti->name ?? '-' }} · {{ $pembayaran->pengajuanSewa->unit->name ?? '-' }}
                </p>
            </div>
            <span class="text-xs font-semibold px-3 py-2 rounded-full {{ $pembayaran->status === 'terverifikasi' ? 'bg-green-50 text-green-700' : ($pembayaran->status === 'ditolak' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">
                {{ str_replace('_', ' ', ucfirst($pembayaran->status ?? 'tercatat')) }}
            </span>
        </div>

        <dl class="grid sm:grid-cols-2 gap-x-8 gap-y-5 text-sm">
            <div>
                <dt class="text-neutral-500">Penyewa</dt>
                <dd class="font-medium mt-1">{{ $pembayaran->pengajuanSewa->penyewa->name ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-neutral-500">Tanggal bayar</dt>
                <dd class="font-medium mt-1">{{ $pembayaran->tanggal_bayar->translatedFormat('d M Y') }}</dd>
            </div>
            <div>
                <dt class="text-neutral-500">Metode</dt>
                <dd class="font-medium mt-1">{{ str_replace('_', ' ', ucfirst($pembayaran->metode_pembayaran ?? '-')) }}</dd>
            </div>
            <div>
                <dt class="text-neutral-500">Dicatat/dikirim oleh</dt>
                <dd class="font-medium mt-1">{{ $pembayaran->pencatat->name ?? '-' }}</dd>
            </div>
        </dl>
        @if ($pembayaran->bukti_pembayaran)
            <div class="mt-8">
                <h2 class="font-semibold mb-3">Bukti transfer</h2>
                <a href="{{ route('pembayaran.proof', $pembayaran) }}" target="_blank" rel="noopener">
                    <img src="{{ route('pembayaran.proof', $pembayaran) }}" alt="Bukti pembayaran" class="max-h-[520px] rounded-lg border border-neutral-200 object-contain">
                </a>
            </div>
        @endif
        @if ($pembayaran->catatan)
            <div class="mt-6 border-l-2 border-neutral-300 pl-4 text-sm text-neutral-600 whitespace-pre-line">
                {{ $pembayaran->catatan }}
            </div>
        @endif

        @if (in_array(auth()->user()->role, ['admin', 'pemilik']) && ($pembayaran->status ?? '') === 'menunggu_verifikasi')
            <form
                method="POST"
                action="{{ route('kelola.pembayaran.verify', $pembayaran) }}"
                class="mt-8 pt-6 border-t border-neutral-200 space-y-4"
            >
                @csrf
                @method('PATCH')

                <div>
                    <label for="catatan_verifikasi" class="block text-sm font-medium mb-2">
                        Catatan pemeriksaan (opsional)
                    </label>
                    <textarea
                        name="catatan_verifikasi"
                        id="catatan_verifikasi"
                        rows="2"
                        class="w-full rounded-lg border-neutral-300 text-sm"
                    ></textarea>
                </div>

                <div class="flex flex-wrap gap-3">
                    <button name="status" value="terverifikasi" class="bg-green-700 text-white px-5 py-3 rounded-lg text-sm font-semibold">
                        Verifikasi pembayaran
                    </button>
                    <button name="status" value="ditolak" class="bg-white border border-red-300 text-red-700 px-5 py-3 rounded-lg text-sm font-semibold">
                        Tolak bukti
                    </button>
                </div>
            </form>
        @endif

        <a href="{{ route('kelola.pembayaran.index') }}" class="inline-block mt-8 text-sm text-neutral-500 hover:text-neutral-900">
            ← Kembali ke daftar pembayaran
        </a>
    </div>
</x-app-layout>
