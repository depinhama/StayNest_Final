<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-neutral-900">Log Aktivitas</h1>
    </x-slot>

    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if ($activityLogs->isEmpty())
            <div class="bg-white border border-neutral-100 rounded-xl p-10 text-center text-neutral-500">
                Belum ada aktivitas tercatat.
            </div>
        @else
            <div class="bg-white rounded-xl border border-neutral-100 shadow-sm overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-neutral-100 text-neutral-500 text-left">
                        <tr>
                            <th class="px-4 py-3 font-medium">Waktu</th>
                            <th class="px-4 py-3 font-medium">Pengguna</th>
                            <th class="px-4 py-3 font-medium">Aktivitas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @foreach ($activityLogs as $log)
                            <tr>
                                <td class="px-4 py-3 text-neutral-500 whitespace-nowrap">{{ $log->created_at->translatedFormat('d M Y H:i') }}</td>
                                <td class="px-4 py-3 font-medium text-neutral-900">{{ $log->user->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-neutral-900">{{ $log->deskripsi }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-8">
                {{ $activityLogs->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
