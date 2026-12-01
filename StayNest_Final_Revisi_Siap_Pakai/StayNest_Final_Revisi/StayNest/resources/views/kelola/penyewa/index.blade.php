<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-neutral-900">Data Penyewa</h1>
    </x-slot>

    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if ($penyewa->isEmpty())
            <div class="bg-white border border-neutral-100 rounded-xl p-10 text-center text-neutral-500">
                Belum ada penyewa terdaftar.
            </div>
        @else
            <div class="bg-white rounded-xl border border-neutral-100 shadow-sm overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-neutral-100 text-neutral-500 text-left">
                        <tr>
                            <th class="px-4 py-3 font-medium">Nama</th>
                            <th class="px-4 py-3 font-medium">Email</th>
                            <th class="px-4 py-3 font-medium">Telepon</th>
                            <th class="px-4 py-3 font-medium">Jumlah Pengajuan</th>
                            <th class="px-4 py-3 font-medium sr-only">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @foreach ($penyewa as $item)
                            <tr>
                                <td class="px-4 py-3 font-medium text-neutral-900">{{ $item->name }}</td>
                                <td class="px-4 py-3 text-neutral-500">{{ $item->email }}</td>
                                <td class="px-4 py-3 text-neutral-500">{{ $item->phone ?? '-' }}</td>
                                <td class="px-4 py-3 text-neutral-900">{{ $item->pengajuan_sewa_sebagai_penyewa_count }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('kelola.penyewa.show', $item) }}" class="text-primary font-medium hover:underline">Lihat</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-8">
                {{ $penyewa->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
