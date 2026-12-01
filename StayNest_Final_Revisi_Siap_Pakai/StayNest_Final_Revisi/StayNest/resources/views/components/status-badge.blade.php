@props(['status'])

@php
    $map = [
        // Unit availability
        'tersedia' => ['label' => 'Tersedia', 'color' => 'success'],
        'tidak_tersedia' => ['label' => 'Tidak Tersedia', 'color' => 'danger'],

        // Pengajuan Sewa
        'diajukan' => ['label' => 'Diajukan', 'color' => 'warning'],
        'ditinjau' => ['label' => 'Ditinjau Pemilik', 'color' => 'warning'],
        'disetujui' => ['label' => 'Disetujui', 'color' => 'success'],
        'ditolak' => ['label' => 'Ditolak', 'color' => 'danger'],
        'menunggu_pembayaran' => ['label' => 'Menunggu Pembayaran', 'color' => 'warning'],
        'aktif' => ['label' => 'Aktif', 'color' => 'success'],
        'selesai' => ['label' => 'Selesai', 'color' => 'success'],
        'dibatalkan' => ['label' => 'Dibatalkan', 'color' => 'danger'],

        // Booking Survey
        'dikonfirmasi' => ['label' => 'Dikonfirmasi', 'color' => 'success'],

        // Verifikasi Pemilik
        'belum_verifikasi' => ['label' => 'Belum Verifikasi', 'color' => 'danger'],
        'menunggu_verifikasi' => ['label' => 'Menunggu Verifikasi', 'color' => 'warning'],
        'terverifikasi' => ['label' => 'Terverifikasi', 'color' => 'success'],
    ];

    $entry = $map[$status] ?? ['label' => ucfirst(str_replace('_', ' ', (string) $status)), 'color' => 'neutral'];

    $colorClasses = [
        'success' => 'bg-success/10 text-success border border-success/30',
        'warning' => 'bg-warning/10 text-warning border border-warning/30',
        'danger' => 'bg-danger/10 text-danger border border-danger/30',
        'neutral' => 'bg-neutral-100 text-neutral-500 border border-neutral-500/20',
    ][$entry['color']];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold whitespace-nowrap $colorClasses"]) }}>
    {{ $entry['label'] }}
</span>
