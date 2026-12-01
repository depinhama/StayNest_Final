<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penyewaan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #1a1a1a; }
        h1 { font-size: 18px; margin-bottom: 4px; }
        p.subtitle { color: #666; margin-top: 0; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
        th { background: #f5f5f5; }
    </style>
</head>
<body>
    <h1>Laporan Penyewaan</h1>
    <p class="subtitle">Dicetak pada {{ now()->translatedFormat('d M Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Kamar</th>
                <th>Properti</th>
                <th>Penyewa</th>
                <th>Periode</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pengajuanSewa as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->unit->name ?? '-' }}</td>
                    <td>{{ $item->unit->properti->name ?? '-' }}</td>
                    <td>{{ $item->penyewa->name ?? '-' }}</td>
                    <td>
                        @if ($item->tanggal_mulai)
                            {{ $item->tanggal_mulai->translatedFormat('d M Y') }} - {{ $item->tanggal_selesai?->translatedFormat('d M Y') }}
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ ucfirst(str_replace('_', ' ', $item->status)) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
