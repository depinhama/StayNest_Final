<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <p class="text-sm text-neutral-500">
                    <a href="{{ route('dashboard-pemilik.properti.index') }}" class="hover:text-primary">Kelola Properti</a>
                    <span class="mx-1">/</span> {{ $properti->name }}
                </p>
                <h1 class="text-2xl font-bold text-neutral-900">Kelola Kamar</h1>
            </div>
            <a href="{{ route('dashboard-pemilik.properti.units.create', $properti) }}" class="bg-primary hover:bg-primary-light text-white text-sm font-semibold rounded-md px-4 py-2.5 inline-block text-center">
                + Tambah Kamar
            </a>
        </div>
    </x-slot>

    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if ($units->isEmpty())
            <div class="bg-white border border-neutral-100 rounded-xl p-10 text-center text-neutral-500">
                Belum ada unit pada properti ini.
            </div>
        @else
            <div class="bg-white rounded-xl border border-neutral-100 shadow-sm overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-neutral-100 text-neutral-500 text-left">
                        <tr>
                            <th class="px-4 py-3 font-medium">Nama Kamar</th>
                            <th class="px-4 py-3 font-medium">Harga</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                            <th class="px-4 py-3 font-medium sr-only">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @foreach ($units as $unit)
                            <tr>
                                <td class="px-4 py-3 font-medium text-neutral-900">{{ $unit->name }}</td>
                                <td class="px-4 py-3 text-neutral-900">Rp{{ number_format($unit->price, 0, ',', '.') }}/{{ $unit->price_unit }}</td>
                                <td class="px-4 py-3"><x-status-badge :status="$unit->status" /></td>
                                <td class="px-4 py-3 text-right space-x-3 whitespace-nowrap">
                                    <a href="{{ route('dashboard-pemilik.properti.units.edit', [$properti, $unit]) }}" class="text-primary font-medium hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('dashboard-pemilik.properti.units.destroy', [$properti, $unit]) }}" onsubmit="return confirm('Hapus unit ini?');" class="inline">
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
        @endif
    </div>
</x-app-layout>
