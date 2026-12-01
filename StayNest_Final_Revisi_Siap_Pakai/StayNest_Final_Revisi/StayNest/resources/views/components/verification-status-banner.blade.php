@props(['user'])

@php
    $status = $user->verification_status;
    $config = [
        'belum_verifikasi' => [
            'title' => 'Akun Anda belum diverifikasi',
            'desc' => 'Lengkapi verifikasi identitas (KTP) supaya Anda bisa membuat Properti & Kamar.',
            'color' => 'danger',
        ],
        'menunggu_verifikasi' => [
            'title' => 'Verifikasi sedang ditinjau',
            'desc' => 'Dokumen Anda sedang diperiksa. Tombol "Tambah Properti" akan aktif setelah disetujui.',
            'color' => 'warning',
        ],
        'terverifikasi' => [
            'title' => 'Akun Anda sudah terverifikasi',
            'desc' => 'Anda bisa membuat dan mengelola Properti & Kamar sekarang.',
            'color' => 'success',
        ],
        'ditolak' => [
            'title' => 'Verifikasi ditolak',
            'desc' => 'Silakan ajukan ulang dokumen verifikasi Anda.',
            'color' => 'danger',
        ],
    ][$status] ?? ['title' => 'Status verifikasi tidak diketahui', 'desc' => '', 'color' => 'neutral'];

    $colorClasses = [
        'success' => 'bg-success/10 border-success text-success',
        'warning' => 'bg-warning/10 border-warning text-warning',
        'danger' => 'bg-danger/10 border-danger text-danger',
        'neutral' => 'bg-neutral-100 border-neutral-500/30 text-neutral-500',
    ][$config['color']];
@endphp

<div class="rounded-xl border p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 {{ $colorClasses }}">
    <div class="flex items-start gap-3">
        <div>
            <p class="font-semibold text-neutral-900">{{ $config['title'] }}</p>
            <p class="text-sm text-neutral-500 mt-0.5">{{ $config['desc'] }}</p>
        </div>
    </div>
    <div class="flex items-center gap-2">
        <x-status-badge :status="$status" />
        @if ($status !== 'terverifikasi' && $status !== 'menunggu_verifikasi')
            <a href="{{ route('dashboard-pemilik.verifikasi.create') }}" class="whitespace-nowrap text-sm font-semibold bg-primary text-white rounded-md px-4 py-2 hover:bg-primary-light">
                Verifikasi Sekarang
            </a>
        @endif
    </div>
</div>
