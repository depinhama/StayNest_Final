<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-neutral-900">Kelola Pembayaran</h1>
    </x-slot>

    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if ($pembayaran->isEmpty())
            <div class="bg-white border border-neutral-100 rounded-xl p-10 text-center text-neutral-500">
                Belum ada pembayaran yang tercatat.
            </div>
        @else
            <div class="bg-white rounded-xl border border-neutral-100 shadow-sm overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-neutral-100 text-neutral-500 text-left">
                        <tr>
                            <th class="px-4 py-3 font-medium">Kamar</th>
                            <th class="px-4 py-3 font-medium">Penyewa</th>
                            <th class="px-4 py-3 font-medium">Jumlah</th>
                            <th class="px-4 py-3 font-medium">Tanggal Bayar</th><th class="px-4 py-3 font-medium">Status</th>
                            <th class="px-4 py-3 font-medium sr-only">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @foreach ($pembayaran as $item)
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-medium text-neutral-900">{{ $item->pengajuanSewa->unit->name ?? '-' }}</p>
                                    <p class="text-neutral-500 text-xs">{{ $item->pengajuanSewa->unit->properti->name ?? '-' }}</p>
                                </td>
                                <td class="px-4 py-3 text-neutral-900">{{ $item->pengajuanSewa->penyewa->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-neutral-900">Rp{{ number_format($item->jumlah, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-neutral-500">{{ $item->tanggal_bayar->translatedFormat('d M Y') }}</td>
                                <td class="px-4 py-3"><span class="text-xs font-semibold {{ $item->status === 'terverifikasi' ? 'text-green-700' : ($item->status === 'ditolak' ? 'text-red-700' : 'text-amber-700') }}">{{ str_replace('_', ' ', ucfirst($item->status ?? 'tercatat')) }}</span></td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('kelola.pembayaran.show', $item) }}" class="text-primary font-medium hover:underline">Lihat</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-8">
                {{ $pembayaran->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
