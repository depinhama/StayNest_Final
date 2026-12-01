<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[.18em] text-neutral-500">Ruang pengelolaan properti</p>
                <h1 class="text-2xl font-semibold text-neutral-900">Dashboard Pemilik</h1>
                <p class="text-sm text-neutral-500 mt-1">
                    Selamat datang, {{ auth()->user()->name }}. Berikut ringkasan usaha sewa Anda.
                </p>
            </div>
            <span class="text-sm text-neutral-500">{{ now()->translatedFormat('l, d F Y') }}</span>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-9 space-y-10">
        <x-verification-status-banner :user="auth()->user()" />

        {{-- Ringkasan statistik --}}
        <section class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 rounded-xl border border-neutral-300 bg-white shadow-sm divide-x divide-y xl:divide-y-0 divide-neutral-300 overflow-hidden">
            <div class="p-4 sm:p-5">
                <p class="text-sm text-neutral-500">Properti</p>
                <p class="text-3xl font-semibold mt-2">{{ $propertiCount }}</p>
                <a href="{{ route('dashboard-pemilik.properti.index') }}" class="inline-block mt-2 text-xs text-primary hover:underline">Kelola properti →</a>
            </div>

            <div class="p-4 sm:p-5">
                <p class="text-sm text-neutral-500">Kamar/unit</p>
                <p class="text-3xl font-semibold mt-2">{{ $unitCount }}</p>
                <a href="{{ route('dashboard-pemilik.properti.index') }}" class="inline-block mt-2 text-xs text-primary hover:underline">Lihat unit →</a>
            </div>

            <div class="p-4 sm:p-5">
                <p class="text-sm text-neutral-500">Pengajuan masuk</p>
                <p class="text-3xl font-semibold mt-2">{{ $pengajuanMasukCount }}</p>
                <a href="{{ route('dashboard-pemilik.pengajuan-sewa.index') }}" class="inline-block mt-2 text-xs text-primary hover:underline">Tinjau pengajuan →</a>
            </div>

            <div class="p-4 sm:p-5">
                <p class="text-sm text-neutral-500">Bukti pembayaran</p>
                <p class="text-3xl font-semibold mt-2">{{ $pembayaranMenungguCount }}</p>
                <a href="{{ route('kelola.pembayaran.index') }}" class="inline-block mt-2 text-xs text-primary hover:underline">Periksa bukti →</a>
            </div>

            <div class="p-4 sm:p-5">
                <p class="text-sm text-neutral-500">Pemasukan bulan ini</p>
                <p class="text-lg font-semibold mt-3">Rp{{ number_format($totalPembayaranBulanIni, 0, ',', '.') }}</p>
                <a href="{{ route('dashboard-pemilik.laporan-keuangan.index') }}" class="inline-block mt-2 text-xs text-primary hover:underline">Laporan keuangan →</a>
            </div>

            <div class="p-4 sm:p-5">
                <p class="text-sm text-neutral-500">Pengeluaran bulan ini</p>
                <p class="text-lg font-semibold mt-3">Rp{{ number_format($totalPengeluaranBulanIni, 0, ',', '.') }}</p>
                <a href="{{ route('dashboard-pemilik.pengeluaran.index') }}" class="inline-block mt-2 text-xs text-primary hover:underline">Lihat pengeluaran →</a>
            </div>
        </section>

        {{-- Menu pengelolaan --}}
        <section>
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-lg font-semibold">Kelola bisnis properti</h2>
                    <p class="text-sm text-neutral-500">Akses fitur berdasarkan kegiatan pengelolaan.</p>
                </div>

                @if(auth()->user()->isTerverifikasi())
                    <a href="{{ route('dashboard-pemilik.properti.create') }}" class="text-sm font-semibold text-primary hover:underline">
                        + Tambah properti
                    </a>
                @endif
            </div>

            <div class="grid md:grid-cols-2 gap-0 rounded-xl border border-neutral-300 bg-white shadow-sm overflow-hidden">
                {{-- Operasional --}}
                <div class="px-5 sm:px-6 divide-y divide-neutral-300 border-b md:border-b-0 md:border-r-2 border-neutral-300">
                    <p class="text-xs uppercase tracking-wider text-neutral-500 pt-3 pb-2">
                        Operasional
                    </p>

                    <a href="{{ route('dashboard-pemilik.properti.index') }}" class="py-4 flex justify-between gap-4 group transition-colors hover:bg-neutral-50">
                        <span>
                            <b class="font-medium group-hover:text-primary">Properti dan unit</b>
                            <small class="block text-neutral-500 mt-1">Kelola informasi, harga, foto, dan fasilitas.</small>
                        </span>
                        <span>→</span>
                    </a>

                    <a href="{{ route('dashboard-pemilik.pengajuan-sewa.index') }}" class="py-4 flex justify-between gap-4 group transition-colors hover:bg-neutral-50">
                        <span>
                            <b class="font-medium group-hover:text-primary">Pengajuan sewa</b>
                            <small class="block text-neutral-500 mt-1">Tinjau calon penyewa dan proses kontrak.</small>
                        </span>
                        <span>→</span>
                    </a>

                    <a href="{{ route('dashboard-pemilik.booking-survey.index') }}" class="py-4 flex justify-between gap-4 group transition-colors hover:bg-neutral-50">
                        <span>
                            <b class="font-medium group-hover:text-primary">Jadwal survei</b>
                            <small class="block text-neutral-500 mt-1">Atur kunjungan calon penyewa.</small>
                        </span>
                        <span>→</span>
                    </a>

                    <a href="{{ route('kelola.penyewa.index') }}" class="py-4 flex justify-between gap-4 group transition-colors hover:bg-neutral-50">
                        <span>
                            <b class="font-medium group-hover:text-primary">Data penyewa</b>
                            <small class="block text-neutral-500 mt-1">Lihat penyewa yang terdaftar.</small>
                        </span>
                        <span>→</span>
                    </a>

                    <a href="{{ route('kelola.pembayaran.index') }}" class="py-4 flex justify-between gap-4 group transition-colors hover:bg-neutral-50">
                        <span>
                            <b class="font-medium group-hover:text-primary">Pembayaran</b>
                            <small class="block text-neutral-500 mt-1">Periksa bukti dan catat transaksi.</small>
                        </span>
                        <span>→</span>
                    </a>
                </div>

                {{-- Keuangan dan pengaturan --}}
                <div class="px-5 sm:px-6 divide-y divide-neutral-300">
                    <p class="text-xs uppercase tracking-wider text-neutral-500 pt-3 pb-2">
                        Keuangan dan pengaturan
                    </p>

                    <a href="{{ route('dashboard-pemilik.pengeluaran.index') }}" class="py-4 flex justify-between gap-4 group transition-colors hover:bg-neutral-50">
                        <span>
                            <b class="font-medium group-hover:text-primary">Pengeluaran</b>
                            <small class="block text-neutral-500 mt-1">Catat biaya operasional properti.</small>
                        </span>
                        <span>→</span>
                    </a>

                    <a href="{{ route('dashboard-pemilik.laporan-keuangan.index') }}" class="py-4 flex justify-between gap-4 group transition-colors hover:bg-neutral-50">
                        <span>
                            <b class="font-medium group-hover:text-primary">Laporan keuangan</b>
                            <small class="block text-neutral-500 mt-1">Pantau pemasukan dan pengeluaran.</small>
                        </span>
                        <span>→</span>
                    </a>

                    <a href="{{ route('kelola.laporan-penyewaan.index') }}" class="py-4 flex justify-between gap-4 group transition-colors hover:bg-neutral-50">
                        <span>
                            <b class="font-medium group-hover:text-primary">Laporan penyewaan</b>
                            <small class="block text-neutral-500 mt-1">Rekap unit dan masa sewa.</small>
                        </span>
                        <span>→</span>
                    </a>

                    <a href="{{ route('dashboard-pemilik.admin-account.index') }}" class="py-4 flex justify-between gap-4 group transition-colors hover:bg-neutral-50">
                        <span>
                            <b class="font-medium group-hover:text-primary">Akun admin</b>
                            <small class="block text-neutral-500 mt-1">Atur akses staf operasional.</small>
                        </span>
                        <span>→</span>
                    </a>

                    <a href="{{ route('dashboard-pemilik.aktivitas.index') }}" class="py-4 flex justify-between gap-4 group transition-colors hover:bg-neutral-50">
                        <span>
                            <b class="font-medium group-hover:text-primary">Log aktivitas</b>
                            <small class="block text-neutral-500 mt-1">Riwayat tindakan pengguna sistem.</small>
                        </span>
                        <span>→</span>
                    </a>

                    <a href="{{ route('dashboard-pemilik.pengaturan.edit') }}" class="py-4 flex justify-between gap-4 group transition-colors hover:bg-neutral-50">
                        <span>
                            <b class="font-medium group-hover:text-primary">Pengaturan sistem</b>
                            <small class="block text-neutral-500 mt-1">Atur preferensi operasional.</small>
                        </span>
                        <span>→</span>
                    </a>
                </div>
            </div>
        </section>

        {{-- Daftar properti --}}
        <section>
            <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 class="text-lg font-semibold text-neutral-900">Properti Anda</h2>
                    <p class="mt-1 text-sm text-neutral-500">Ringkasan properti dan jumlah unit yang terdaftar.</p>
                </div>
                <a href="{{ route('dashboard-pemilik.properti.index') }}" class="text-sm font-semibold text-primary hover:underline">Kelola properti →</a>
            </div>

            <div class="overflow-hidden rounded-xl border border-neutral-200 bg-white shadow-sm">
                @if($propertiTerbaru->isEmpty())
                    <p class="px-5 py-8 text-sm text-neutral-500">Belum ada properti. Tambahkan properti untuk mulai menerima penyewa.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[520px] text-left text-sm">
                            <thead class="bg-neutral-50 text-xs uppercase tracking-wide text-neutral-500">
                                <tr>
                                    <th class="px-5 py-3 font-semibold">Properti</th>
                                    <th class="px-5 py-3 font-semibold">Lokasi</th>
                                    <th class="px-5 py-3 text-center font-semibold">Jumlah unit</th>
                                    <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-200">
                                @foreach($propertiTerbaru as $properti)
                                    <tr class="hover:bg-neutral-50">
                                        <td class="px-5 py-4 font-semibold text-neutral-900">{{ $properti->name }}</td>
                                        <td class="px-5 py-4 text-neutral-600">{{ $properti->city }}</td>
                                        <td class="px-5 py-4 text-center text-neutral-600">{{ $properti->units_count }}</td>
                                        <td class="px-5 py-4 text-right"><a href="{{ route('dashboard-pemilik.properti.units.index', $properti) }}" class="font-semibold text-primary hover:underline">Lihat unit</a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </section>

        {{-- Data penyewa dan pengajuan --}}
        <section>
            <div class="mb-4">
                <h2 class="text-lg font-semibold text-neutral-900">Pengajuan terbaru</h2>
                <p class="mt-1 text-sm text-neutral-500">Daftar calon penyewa dan perkembangan permintaan sewa.</p>
            </div>

            <div class="overflow-hidden rounded-xl border border-neutral-200 bg-white shadow-sm">
                @if($pengajuanTerbaru->isEmpty())
                    <p class="px-5 py-8 text-sm text-neutral-500">Belum ada pengajuan sewa.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[640px] text-left text-sm">
                            <thead class="bg-neutral-50 text-xs uppercase tracking-wide text-neutral-500">
                                <tr>
                                    <th class="px-5 py-3 font-semibold">Penyewa</th>
                                    <th class="px-5 py-3 font-semibold">Properti / unit</th>
                                    <th class="px-5 py-3 font-semibold">Tanggal</th>
                                    <th class="px-5 py-3 font-semibold">Status</th>
                                    <th class="px-5 py-3 text-right font-semibold">Detail</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-200">
                                @foreach($pengajuanTerbaru as $item)
                                    <tr class="hover:bg-neutral-50">
                                        <td class="px-5 py-4 font-medium text-neutral-900">{{ $item->penyewa->name ?? 'Penyewa' }}</td>
                                        <td class="px-5 py-4 text-neutral-600">{{ $item->unit->properti->name ?? '-' }}<span class="block text-xs text-neutral-500">{{ $item->unit->name ?? 'Unit' }}</span></td>
                                        <td class="px-5 py-4 whitespace-nowrap text-neutral-600">{{ $item->created_at->translatedFormat('d M Y') }}</td>
                                        <td class="px-5 py-4"><x-status-badge :status="$item->status" /></td>
                                        <td class="px-5 py-4 text-right"><a href="{{ route('pengajuan-sewa.show', $item) }}" class="font-semibold text-primary hover:underline">Buka</a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </section>

        {{-- Transaksi pembayaran --}}
        <section>
            <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 class="text-lg font-semibold text-neutral-900">Pembayaran terbaru</h2>
                    <p class="mt-1 text-sm text-neutral-500">Transaksi dari pengajuan sewa pada properti Anda.</p>
                </div>
                <a href="{{ route('kelola.pembayaran.index') }}" class="text-sm font-semibold text-primary hover:underline">Semua pembayaran →</a>
            </div>

            <div class="overflow-hidden rounded-xl border border-neutral-200 bg-white shadow-sm">
                @if($pembayaranTerbaru->isEmpty())
                    <p class="px-5 py-8 text-sm text-neutral-500">Belum ada transaksi pembayaran.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[640px] text-left text-sm">
                            <thead class="bg-neutral-50 text-xs uppercase tracking-wide text-neutral-500">
                                <tr>
                                    <th class="px-5 py-3 font-semibold">Penyewa</th>
                                    <th class="px-5 py-3 font-semibold">Properti / unit</th>
                                    <th class="px-5 py-3 font-semibold">Tanggal</th>
                                    <th class="px-5 py-3 text-right font-semibold">Jumlah</th>
                                    <th class="px-5 py-3 text-right font-semibold">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-200">
                                @foreach($pembayaranTerbaru as $pembayaran)
                                    <tr class="hover:bg-neutral-50">
                                        <td class="px-5 py-4 font-medium text-neutral-900">{{ $pembayaran->pengajuanSewa->penyewa->name ?? 'Penyewa' }}</td>
                                        <td class="px-5 py-4 text-neutral-600">{{ $pembayaran->pengajuanSewa->unit->properti->name ?? '-' }}<span class="block text-xs text-neutral-500">{{ $pembayaran->pengajuanSewa->unit->name ?? 'Unit' }}</span></td>
                                        <td class="px-5 py-4 whitespace-nowrap text-neutral-600">{{ $pembayaran->tanggal_bayar?->translatedFormat('d M Y') ?? '-' }}</td>
                                        <td class="px-5 py-4 text-right font-semibold text-neutral-900">Rp{{ number_format($pembayaran->jumlah, 0, ',', '.') }}</td>
                                        <td class="px-5 py-4 text-right"><x-status-badge :status="$pembayaran->status ?? 'tercatat'" /></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </section>
    </div>
</x-app-layout>
