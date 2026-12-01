<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-neutral-900">Laporan Penyewaan</h1>
            <a href="{{ route('kelola.laporan-penyewaan.cetak', request()->query()) }}" class="bg-primary hover:bg-primary-light text-white text-sm font-semibold rounded-md px-4 py-2.5">
                Cetak PDF
            </a>
        </div>
    </x-slot>

    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <form method="GET" class="bg-white rounded-xl border border-neutral-100 shadow-sm p-4 flex flex-wrap gap-3 items-end">
            <div>
                <label for="status" class="block text-xs font-medium text-neutral-900 mb-1">Status</label>
                <select id="status" name="status" class="rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
                    <option value="">Semua Status</option>
                    @foreach (['diajukan', 'ditinjau', 'disetujui', 'ditolak', 'menunggu_pembayaran', 'aktif', 'selesai', 'dibatalkan'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="dari" class="block text-xs font-medium text-neutral-900 mb-1">Dari Tanggal</label>
                <input type="date" id="dari" name="dari" value="{{ request('dari') }}" class="rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
            </div>
            <div>
                <label for="sampai" class="block text-xs font-medium text-neutral-900 mb-1">Sampai Tanggal</label>
                <input type="date" id="sampai" name="sampai" value="{{ request('sampai') }}" class="rounded-md border-neutral-100 focus:border-primary focus:ring-primary text-sm">
            </div>
            <button type="submit" class="bg-neutral-900 text-white text-sm font-semibold rounded-md px-4 py-2.5">Filter</button>
        </form>

        @if ($pengajuanSewa->isEmpty())
            <div class="bg-white border border-neutral-100 rounded-xl p-10 text-center text-neutral-500">
                Tidak ada data pengajuan sewa untuk filter ini.
            </div>
        @else
            <div class="bg-white rounded-xl border border-neutral-100 shadow-sm overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-neutral-100 text-neutral-500 text-left">
                        <tr>
                            <th class="px-4 py-3 font-medium">Kamar</th>
                            <th class="px-4 py-3 font-medium">Penyewa</th>
                            <th class="px-4 py-3 font-medium">Periode</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @foreach ($pengajuanSewa as $item)
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-medium text-neutral-900">{{ $item->unit->name ?? '-' }}</p>
                                    <p class="text-neutral-500 text-xs">{{ $item->unit->properti->name ?? '-' }}</p>
                                </td>
                                <td class="px-4 py-3 text-neutral-900">{{ $item->penyewa->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-neutral-500">
                                    @if ($item->tanggal_mulai)
                                        {{ $item->tanggal_mulai->translatedFormat('d M Y') }} - {{ $item->tanggal_selesai?->translatedFormat('d M Y') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-4 py-3"><x-status-badge :status="$item->status" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div>
                {{ $pengajuanSewa->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
