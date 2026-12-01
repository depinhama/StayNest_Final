<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-neutral-900">Kelola Akun Admin</h1>
            <a href="{{ route('dashboard-pemilik.admin-account.create') }}" class="bg-primary hover:bg-primary-light text-white text-sm font-semibold rounded-md px-4 py-2.5">
                + Tambah Admin
            </a>
        </div>
    </x-slot>

    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if ($adminAccounts->isEmpty())
            <div class="bg-white border border-neutral-100 rounded-xl p-10 text-center text-neutral-500">
                Belum ada akun admin.
            </div>
        @else
            <div class="bg-white rounded-xl border border-neutral-100 shadow-sm overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-neutral-100 text-neutral-500 text-left">
                        <tr>
                            <th class="px-4 py-3 font-medium">Nama</th>
                            <th class="px-4 py-3 font-medium">Email</th>
                            <th class="px-4 py-3 font-medium">Dibuat oleh</th>
                            <th class="px-4 py-3 font-medium sr-only">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @foreach ($adminAccounts as $admin)
                            <tr>
                                <td class="px-4 py-3 font-medium text-neutral-900">{{ $admin->name }}</td>
                                <td class="px-4 py-3 text-neutral-500">{{ $admin->email }}</td>
                                <td class="px-4 py-3 text-neutral-500">{{ $admin->creator->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-right space-x-3">
                                    <a href="{{ route('dashboard-pemilik.admin-account.edit', $admin) }}" class="text-primary font-medium hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('dashboard-pemilik.admin-account.destroy', $admin) }}" onsubmit="return confirm('Hapus akun admin ini?');" class="inline">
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
