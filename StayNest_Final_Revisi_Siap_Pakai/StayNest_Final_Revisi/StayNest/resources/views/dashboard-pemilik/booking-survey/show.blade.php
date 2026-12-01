<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-neutral-900">Detail Booking Survey</h1>
    </x-slot>

    @php
        $isOwnerView = auth()->id() === $bookingSurvey->owner_id;
        $isNegative = in_array($bookingSurvey->status, ['ditolak', 'dibatalkan'], true);

        $steps = $isNegative
            ? [
                ['value' => 'diajukan', 'label' => 'Diajukan'],
                ['value' => $bookingSurvey->status, 'label' => $bookingSurvey->status === 'ditolak' ? 'Ditolak' : 'Dibatalkan'],
            ]
            : [
                ['value' => 'diajukan', 'label' => 'Diajukan'],
                ['value' => 'dikonfirmasi', 'label' => 'Dikonfirmasi Pemilik'],
                ['value' => 'selesai', 'label' => 'Selesai'],
            ];
    @endphp

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="bg-white rounded-xl border border-neutral-100 shadow-sm p-6">
            <x-status-timeline :steps="$steps" :current="$bookingSurvey->status" />
        </div>

        <div class="bg-white rounded-xl border border-neutral-100 shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-neutral-900">Informasi Booking</h2>
                <x-status-badge :status="$bookingSurvey->status" />
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <dt class="text-neutral-500">Kamar</dt>
                    <dd class="font-medium text-neutral-900">{{ $bookingSurvey->unit->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-neutral-500">Properti</dt>
                    <dd class="font-medium text-neutral-900">{{ $bookingSurvey->unit->properti->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-neutral-500">Penyewa</dt>
                    <dd class="font-medium text-neutral-900">{{ $bookingSurvey->penyewa->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-neutral-500">Jadwal Survey</dt>
                    <dd class="font-medium text-neutral-900">{{ $bookingSurvey->scheduled_at->translatedFormat('d M Y H:i') }}</dd>
                </div>
            </dl>
        </div>

        @if ($isOwnerView)
            <div class="bg-white rounded-xl border border-neutral-100 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-neutral-900 mb-4">Perbarui Status</h2>

                @if (in_array($bookingSurvey->status, ['selesai', 'ditolak', 'dibatalkan']))
                    <p class="text-sm text-neutral-500">Status booking survey ini sudah final.</p>
                @else
                    <div class="flex flex-wrap gap-3">
                        @if ($bookingSurvey->status === 'diajukan')
                            <form method="POST" action="{{ route('booking-survey.update-status', $bookingSurvey) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="dikonfirmasi">
                                <button type="submit" class="bg-primary hover:bg-primary-light text-white text-sm font-semibold rounded-md px-5 py-2.5 min-h-[44px]">
                                    Konfirmasi
                                </button>
                            </form>
                            <form method="POST" action="{{ route('booking-survey.update-status', $bookingSurvey) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="ditolak">
                                <button type="submit" class="border border-danger text-danger hover:bg-danger/5 text-sm font-semibold rounded-md px-5 py-2.5 min-h-[44px]">
                                    Tolak
                                </button>
                            </form>
                        @endif

                        @if ($bookingSurvey->status === 'dikonfirmasi')
                            <form method="POST" action="{{ route('booking-survey.update-status', $bookingSurvey) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="selesai">
                                <button type="submit" class="bg-primary hover:bg-primary-light text-white text-sm font-semibold rounded-md px-5 py-2.5 min-h-[44px]">
                                    Tandai Selesai
                                </button>
                            </form>
                        @endif
                    </div>
                @endif
            </div>
        @endif

        <a href="{{ $isOwnerView ? route('dashboard-pemilik.booking-survey.index') : route('booking-survey.index') }}" class="inline-block text-sm font-medium text-neutral-500 hover:text-neutral-900">
            &larr; Kembali ke daftar
        </a>
    </div>
</x-app-layout>
