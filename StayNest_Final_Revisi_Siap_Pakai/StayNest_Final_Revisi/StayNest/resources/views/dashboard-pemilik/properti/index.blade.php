<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-neutral-900">Kelola Properti</h1>
            @if (auth()->user()->isTerverifikasi())
                <a href="{{ route('dashboard-pemilik.properti.create') }}" class="bg-primary hover:bg-primary-light text-white text-sm font-semibold rounded-md px-4 py-2.5">
                    + Tambah Properti
                </a>
            @else
                <button type="button" disabled title="Selesaikan verifikasi akun terlebih dahulu" class="bg-neutral-100 text-neutral-500 text-sm font-semibold rounded-md px-4 py-2.5 cursor-not-allowed">
                    + Tambah Properti
                </button>
            @endif
        </div>
    </x-slot>

    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @unless (auth()->user()->isTerverifikasi())
            <div class="mb-6">
                <x-verification-status-banner :user="auth()->user()" />
            </div>
        @endunless

        @if ($properti->isEmpty())
            <div class="bg-white border border-neutral-100 rounded-xl p-10 text-center text-neutral-500">
                Anda belum memiliki properti.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($properti as $item)
                    <div class="relative">
                        <x-property-card :properti="$item" />
                        <form method="POST" action="{{ route('dashboard-pemilik.properti.destroy', $item) }}" onsubmit="return confirm('Hapus properti ini beserta seluruh unitnya?');" class="mt-2">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full text-center text-sm font-medium text-danger hover:underline py-1">
                                Hapus Properti
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
