<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-neutral-900">Laporan Keuangan</h1>
    </x-slot>

    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <form method="GET" class="bg-white rounded-xl border border-neutral-100 shadow-sm p-4 flex flex-wrap gap-3 items-end">
            <div>
                <label for="dari" class="block text-xs font-medium text-neutral-900 mb-1">Dari Tanggal</label>
                <input type="date" id="dari" name="dari" value="{{ $dari }}" class="rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
            </div>
            <div>
                <label for="sampai" class="block text-xs font-medium text-neutral-900 mb-1">Sampai Tanggal</label>
                <input type="date" id="sampai" name="sampai" value="{{ $sampai }}" class="rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
            </div>
            <button type="submit" class="bg-neutral-900 text-white text-sm font-semibold rounded-md px-4 py-2.5">Filter</button>
        </form>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <x-dashboard-stat-card label="Total Pemasukan" :value="'Rp'.number_format($totalPemasukan, 0, ',', '.')" />
            <x-dashboard-stat-card label="Total Pengeluaran" :value="'Rp'.number_format($totalPengeluaran, 0, ',', '.')" />
            <x-dashboard-stat-card label="Laba Bersih" :value="'Rp'.number_format($labaBersih, 0, ',', '.')" />
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl border border-neutral-100 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-neutral-900 mb-4">Rincian Pemasukan</h2>
                @if ($pembayaran->isEmpty())
                    <p class="text-sm text-neutral-500">Tidak ada pemasukan pada periode ini.</p>
                @else
                    <div class="divide-y divide-neutral-100">
                        @foreach ($pembayaran as $item)
                            <div class="py-2 flex items-center justify-between text-sm">
                                <span class="text-neutral-900">{{ $item->pengajuanSewa->unit->name ?? '-' }}</span>
                                <span class="font-medium text-success">+Rp{{ number_format($item->jumlah, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-xl border border-neutral-100 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-neutral-900 mb-4">Rincian Pengeluaran</h2>
                @if ($pengeluaran->isEmpty())
                    <p class="text-sm text-neutral-500">Tidak ada pengeluaran pada periode ini.</p>
                @else
                    <div class="divide-y divide-neutral-100">
                        @foreach ($pengeluaran as $item)
                            <div class="py-2 flex items-center justify-between text-sm">
                                <span class="text-neutral-900">{{ ucfirst($item->kategori) }} — {{ $item->properti->name ?? 'Umum' }}</span>
                                <span class="font-medium text-danger">-Rp{{ number_format($item->jumlah, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
