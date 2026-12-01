<x-app-layout>
    <!-- Hero dengan foto properti -->
    <section class="relative isolate overflow-hidden bg-neutral-900 bg-cover bg-center" style="background-image: url('{{ asset('images/staynest-hero.png') }}')">
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-neutral-950/85 via-neutral-900/65 to-neutral-900/20"></div>
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 lg:py-28 text-left">
            <div class="max-w-2xl">
                <span class="inline-flex items-center rounded-full border border-white/30 bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-white">StayNest · Hunian untuk Anda</span>
                <h1 class="mt-5 text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight text-white">Temukan Kontrakan Impian Anda</h1>
                <p class="mt-4 text-white/85 text-base sm:text-lg max-w-xl">
                    StayNest membantu Anda mencari, membandingkan, dan menyewa kontrakan dengan mudah dan transparan.
                </p>
                <form method="GET" action="{{ route('unit.index') }}" class="mt-7 max-w-xl flex flex-col sm:flex-row gap-2 rounded-xl bg-white p-2 shadow-xl">
                    <label for="hero-city" class="sr-only">Cari kota</label>
                    <input
                        type="text"
                        id="hero-city"
                        name="city"
                        value="{{ request('city') }}"
                        placeholder="Cari berdasarkan kota, mis. Malang"
                        class="min-w-0 flex-1 rounded-lg border-0 px-4 py-3 text-sm text-neutral-900 focus:ring-2 focus:ring-primary"
                    >
                    <button type="submit" class="bg-secondary hover:opacity-90 text-white font-semibold text-sm rounded-lg px-7 py-3 transition">
                        Cari Kontrakan
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Available units -->
    <section class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl sm:text-2xl font-semibold text-neutral-900">Kontrakan Tersedia</h2>
            <a href="{{ route('unit.index') }}" class="text-sm font-medium text-primary hover:underline">Lihat Semua</a>
        </div>

        @if ($units->isEmpty())
            <p class="text-neutral-500">Belum ada kontrakan yang tersedia saat ini.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($units as $unit)
                    <x-unit-card :unit="$unit" />
                @endforeach
            </div>
        @endif
    </section>
</x-app-layout>
