<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div><p class="text-xs uppercase tracking-[.18em] text-neutral-500">Pusat operasional</p><h1 class="text-2xl font-semibold text-neutral-900">Dashboard Admin</h1><p class="text-sm text-neutral-500 mt-1">Pantau aktivitas penyewaan dan periksa pembayaran masuk.</p></div>
            <span class="text-sm text-neutral-500">{{ now()->translatedFormat('l, d F Y') }}</span>
        </div>
    </x-slot>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-9 space-y-10">
        <section class="grid grid-cols-2 lg:grid-cols-5 gap-x-8 gap-y-6 border-b border-neutral-200 pb-8">
            <div><p class="text-sm text-neutral-500">Perlu ditinjau</p><p class="text-3xl font-semibold mt-1">{{ $pengajuanPerluDitinjauCount }}</p><a class="text-xs text-primary hover:underline" href="{{ route('dashboard-admin.pengajuan-sewa.index') }}">Lihat pengajuan →</a></div>
            <div><p class="text-sm text-neutral-500">Bukti pembayaran</p><p class="text-3xl font-semibold mt-1">{{ $pembayaranMenungguCount }}</p><a class="text-xs text-primary hover:underline" href="{{ route('kelola.pembayaran.index') }}">Periksa pembayaran →</a></div>
            <div><p class="text-sm text-neutral-500">Sewa aktif</p><p class="text-3xl font-semibold mt-1">{{ $pengajuanAktifCount }}</p></div>
            <div><p class="text-sm text-neutral-500">Penyewa terdaftar</p><p class="text-3xl font-semibold mt-1">{{ $penyewaCount }}</p><a class="text-xs text-primary hover:underline" href="{{ route('kelola.penyewa.index') }}">Data penyewa →</a></div>
            <div><p class="text-sm text-neutral-500">Pembayaran bulan ini</p><p class="text-3xl font-semibold mt-1">{{ $pembayaranBulanIniCount }}</p></div>
        </section>

        <section>
            <div class="flex items-center justify-between mb-4"><div><h2 class="text-lg font-semibold">Menu operasional</h2><p class="text-sm text-neutral-500">Pilih bagian yang ingin dikelola.</p></div></div>
            <div class="divide-y divide-neutral-200 border-y border-neutral-200">
                <a href="{{ route('dashboard-admin.pengajuan-sewa.index') }}" class="py-4 flex justify-between items-center group"><div><p class="font-medium group-hover:text-primary">Pengajuan penyewaan</p><p class="text-sm text-neutral-500">Tinjau permintaan, persetujuan, dan status kontrak.</p></div><span>→</span></a>
                <a href="{{ route('kelola.pembayaran.index') }}" class="py-4 flex justify-between items-center group"><div><p class="font-medium group-hover:text-primary">Verifikasi pembayaran</p><p class="text-sm text-neutral-500">Periksa bukti transfer dan keputusan pembayaran.</p></div><span>→</span></a>
                <a href="{{ route('kelola.penyewa.index') }}" class="py-4 flex justify-between items-center group"><div><p class="font-medium group-hover:text-primary">Data penyewa</p><p class="text-sm text-neutral-500">Lihat profil dan riwayat penyewaan.</p></div><span>→</span></a>
                <a href="{{ route('kelola.laporan-penyewaan.index') }}" class="py-4 flex justify-between items-center group"><div><p class="font-medium group-hover:text-primary">Laporan penyewaan</p><p class="text-sm text-neutral-500">Rekap aktivitas penyewaan properti.</p></div><span>→</span></a>
            </div>
        </section>

        <section>
            <div class="flex items-end justify-between mb-4"><div><h2 class="text-lg font-semibold">Pembayaran terbaru</h2><p class="text-sm text-neutral-500">Transaksi yang baru masuk ke sistem.</p></div><a href="{{ route('kelola.pembayaran.index') }}" class="text-sm text-primary">Semua pembayaran →</a></div>
            @if($pembayaranTerbaru->isEmpty())
                <p class="py-8 text-sm text-neutral-500 border-y border-neutral-200">Belum ada pembayaran.</p>
            @else
                <div class="divide-y divide-neutral-200 border-y border-neutral-200">
                    @foreach($pembayaranTerbaru as $item)
                        <a href="{{ route('kelola.pembayaran.show', $item) }}" class="py-4 flex flex-wrap gap-3 justify-between items-center">
                            <div><p class="font-medium">{{ $item->pengajuanSewa->penyewa->name ?? 'Penyewa' }} · {{ $item->pengajuanSewa->unit->name ?? 'Unit' }}</p><p class="text-xs text-neutral-500">{{ $item->pengajuanSewa->unit->properti->name ?? '-' }} · {{ $item->tanggal_bayar->format('d M Y') }}</p></div>
                            <div class="text-right"><p class="font-semibold">Rp{{ number_format($item->jumlah,0,',','.') }}</p><p class="text-xs text-amber-700">{{ str_replace('_',' ',$item->status ?? 'tercatat') }}</p></div>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
