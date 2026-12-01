<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-neutral-900">Kelola Pengeluaran</h1>
            <a href="{{ route('dashboard-pemilik.pengeluaran.create') }}" class="bg-primary hover:bg-primary-light text-white text-sm font-semibold rounded-md px-4 py-2.5">
                + Tambah Pengeluaran
            </a>
        </div>
    </x-slot>

    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if ($pengeluaran->isEmpty())
            <div class="bg-white border border-neutral-100 rounded-xl p-10 text-center text-neutral-500">
                Belum ada pengeluaran yang dicatat.
            </div>
        @else
            <div class="bg-white rounded-xl border border-neutral-100 shadow-sm overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-neutral-100 text-neutral-500 text-left">
                        <tr>
                            <th class="px-4 py-3 font-medium">Kategori</th>
                            <th class="px-4 py-3 font-medium">Properti</th>
                            <th class="px-4 py-3 font-medium">Jumlah</th>
                            <th class="px-4 py-3 font-medium">Tanggal</th>
                            <th class="px-4 py-3 font-medium sr-only">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @foreach ($pengeluaran as $item)
                            <tr>
                                <td class="px-4 py-3 font-medium text-neutral-900">{{ ucfirst($item->kategori) }}</td>
                                <td class="px-4 py-3 text-neutral-500">{{ $item->properti->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-neutral-900">Rp{{ number_format($item->jumlah, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-neutral-500">{{ $item->tanggal->translatedFormat('d M Y') }}</td>
                                <td class="px-4 py-3 text-right space-x-3">
                                    <a href="{{ route('dashboard-pemilik.pengeluaran.edit', $item) }}" class="text-primary font-medium hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('dashboard-pemilik.pengeluaran.destroy', $item) }}" onsubmit="return confirm('Hapus pengeluaran ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-danger font-medium hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-8">
                {{ $pengeluaran->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
