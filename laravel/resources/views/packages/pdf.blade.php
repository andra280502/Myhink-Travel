<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Paket Wisata - Myhink Travel</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #0f172a; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        p { margin: 0 0 16px; color: #475569; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; vertical-align: top; }
        th { background: #f1f5f9; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Laporan Data Paket Wisata — Myhink Travel</h1>
    <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th style="width: 32px;">No</th>
                <th>Nama Paket</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($packages as $index => $package)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $package->name ?? $package->title }}</strong>
                        @if($package->destination)
                            <br><small>{{ $package->destination }}</small>
                        @endif
                    </td>
                    <td>{{ $package->category?->name ?? '-' }}</td>
                    <td>Rp {{ number_format((float) $package->price, 0, ',', '.') }}</td>
                    <td>{{ $package->description }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada data paket wisata.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
