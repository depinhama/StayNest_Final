<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-neutral-900">Daftar Kontrakan</h1>
    </x-slot>

    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            <div class="lg:col-span-1">
                <x-filter-panel :facilities="$facilities" />
            </div>

            <div class="lg:col-span-3">
                <p class="text-sm text-neutral-500 mb-4">{{ $units->total() }} kontrakan ditemukan</p>

                @if ($units->isEmpty())
                    <div class="bg-white border border-neutral-100 rounded-xl p-10 text-center text-neutral-500">
                        Tidak ada kontrakan yang cocok dengan filter Anda.
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach ($units as $unit)
                            <x-unit-card :unit="$unit" />
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $units->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
