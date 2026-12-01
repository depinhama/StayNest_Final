<x-app-layout>
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <nav class="text-sm text-neutral-500 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('unit.index') }}" class="hover:text-primary">Daftar Kontrakan</a>
            <span class="mx-1">/</span>
            <span class="text-neutral-900">{{ $unit->name }}</span>
        </nav>

        <x-unit-detail-header :unit="$unit" />

        <div class="grid lg:grid-cols-3 gap-6 mt-8">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl border border-neutral-100 shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-neutral-900 mb-3">Deskripsi Kamar</h2>
                    <p class="text-neutral-500 whitespace-pre-line">{{ $unit->description ?: 'Tidak ada deskripsi tambahan.' }}</p>

                    @if ($unit->room_size)
                        <p class="mt-3 text-sm text-neutral-900"><span class="font-medium">Ukuran kamar:</span> {{ $unit->room_size }}</p>
                    @endif
                </div>

                <div class="bg-white rounded-xl border border-neutral-100 shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-neutral-900 mb-3">Fasilitas</h2>
                    @if ($unit->facilities->isEmpty())
                        <p class="text-neutral-500 text-sm">Belum ada informasi fasilitas.</p>
                    @else
                        <div class="flex flex-wrap gap-2">
                            @foreach ($unit->facilities as $facility)
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm bg-neutral-100 text-neutral-900">
                                    {{ $facility->name }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="bg-white rounded-xl border border-neutral-100 shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-neutral-900 mb-3">Tentang Properti</h2>
                    <p class="font-medium text-neutral-900">{{ $unit->properti->name }}</p>
                    <p class="text-sm text-neutral-500 mt-1">{{ $unit->properti->description }}</p>
                    <p class="text-sm text-neutral-500 mt-2">{{ $unit->properti->address }}, {{ $unit->properti->city }}</p>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl border border-neutral-100 shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-neutral-900 mb-3">Dikelola oleh</h2>
                    <p class="text-neutral-900 font-medium">{{ $unit->owner->name ?? '-' }}</p>
                    <p class="text-sm text-neutral-500">Pemilik terverifikasi</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
