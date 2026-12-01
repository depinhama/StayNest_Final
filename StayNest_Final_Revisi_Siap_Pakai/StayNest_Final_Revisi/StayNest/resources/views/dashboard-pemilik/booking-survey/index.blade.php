<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-neutral-900">Kelola Booking Survey</h1>
    </x-slot>

    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if ($bookingSurvey->isEmpty())
            <div class="bg-white border border-neutral-100 rounded-xl p-10 text-center text-neutral-500">
                Belum ada booking survey masuk.
            </div>
        @else
            <div class="bg-white rounded-xl border border-neutral-100 shadow-sm overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-neutral-100 text-neutral-500 text-left">
                        <tr>
                            <th class="px-4 py-3 font-medium">Kamar</th>
                            <th class="px-4 py-3 font-medium">Penyewa</th>
                            <th class="px-4 py-3 font-medium">Jadwal</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                            <th class="px-4 py-3 font-medium sr-only">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @foreach ($bookingSurvey as $booking)
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-medium text-neutral-900">{{ $booking->unit->name ?? '-' }}</p>
                                    <p class="text-neutral-500 text-xs">{{ $booking->unit->properti->name ?? '-' }}</p>
                                </td>
                                <td class="px-4 py-3 text-neutral-900">{{ $booking->penyewa->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-neutral-500">{{ $booking->scheduled_at->translatedFormat('d M Y H:i') }}</td>
                                <td class="px-4 py-3"><x-status-badge :status="$booking->status" /></td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('booking-survey.show', $booking) }}" class="text-primary font-medium hover:underline">Lihat</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-8">
                {{ $bookingSurvey->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
