<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-neutral-500">Akun penyewa</p>
            <h1 class="mt-1 text-2xl font-bold text-neutral-900">Booking Survey</h1>
            <p class="mt-1 text-sm text-neutral-500">Lihat jadwal kunjungan dan konfirmasi dari pemilik.</p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        @if ($bookingSurvey->isEmpty())
            <div class="rounded-xl border border-neutral-200 bg-white px-6 py-12 text-center shadow-sm">
                <h2 class="text-lg font-semibold text-neutral-900">Belum ada booking survey</h2>
                <p class="mt-2 text-sm text-neutral-500">Booking dan jadwal survey Anda akan muncul di halaman ini.</p>
                <a href="{{ route('unit.index') }}" class="mt-5 inline-flex rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-white hover:opacity-90">Cari kontrakan</a>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($bookingSurvey as $booking)
                    @php($unit = $booking->unit)
                    <article class="overflow-hidden rounded-xl border border-neutral-200 bg-white shadow-sm transition hover:shadow-md">
                        <div class="flex flex-col gap-4 p-4 sm:flex-row sm:items-center sm:p-5">
                            <x-unit-photo :unit="$unit" class="h-40 w-full shrink-0 rounded-lg sm:h-28 sm:w-36" />
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="text-base font-semibold text-neutral-900">{{ $unit?->name ?? 'Unit tidak tersedia' }}</h2>
                                    <x-status-badge :status="$booking->status" />
                                </div>
                                <p class="mt-1 truncate text-sm text-neutral-600">
                                    {{ $unit?->properti?->name ?? '-' }}@if($unit?->properti?->city) <span class="mx-1 text-neutral-300">·</span>{{ $unit->properti->city }}@endif
                                </p>
                                <p class="mt-2 text-xs text-neutral-500">Jadwal survey {{ $booking->scheduled_at->translatedFormat('d M Y, H:i') }}</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-3 sm:justify-end">
                                <a href="{{ route('booking-survey.show', $booking) }}" class="inline-flex min-h-10 items-center rounded-lg border border-neutral-300 px-3.5 text-sm font-semibold text-neutral-700 hover:bg-neutral-50">Lihat detail</a>
                                @if ($booking->status === 'diajukan')
                                    <form method="POST" action="{{ route('booking-survey.cancel', $booking) }}" onsubmit="return confirm('Batalkan booking survey ini?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="min-h-10 rounded-lg px-2 text-sm font-semibold text-danger hover:bg-danger/5">Batalkan</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $bookingSurvey->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
