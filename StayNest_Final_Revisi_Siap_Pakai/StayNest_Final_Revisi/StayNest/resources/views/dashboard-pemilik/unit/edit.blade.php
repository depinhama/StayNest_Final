<x-app-layout>
    <x-slot name="header">
        <p class="text-sm text-neutral-500">
            <a href="{{ route('dashboard-pemilik.properti.units.index', $properti) }}" class="hover:text-primary">{{ $properti->name }}</a>
            <span class="mx-1">/</span> Edit Kamar
        </p>
        <h1 class="text-2xl font-bold text-neutral-900">Edit Kamar</h1>
    </x-slot>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-xl border border-neutral-100 shadow-sm p-6">
            <form method="POST" action="{{ route('dashboard-pemilik.properti.units.update', [$properti, $unit]) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')
                @include('dashboard-pemilik.unit._form', ['facilities' => $facilities, 'unit' => $unit])

                <div class="flex gap-3">
                    <button type="submit" class="bg-primary hover:bg-primary-light text-white text-sm font-semibold rounded-md px-6 py-3 min-h-[44px]">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('dashboard-pemilik.properti.units.index', $properti) }}" class="text-sm font-medium text-neutral-500 hover:text-neutral-900 px-4 py-3">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
