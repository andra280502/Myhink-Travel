<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Paket Wisata - Myhink Travel</title>
    <link rel="stylesheet" href="{{ asset('../css/style.css') }}">
    <style>
        body{font-family:Arial,sans-serif;background:#f8fafc;color:#0f172a;margin:0}.wrap{max-width:1100px;margin:40px auto;padding:24px;background:#fff;border-radius:16px;box-shadow:0 4px 20px #0f172a10}header{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:20px}.btn{display:inline-block;padding:9px 14px;border:0;border-radius:8px;background:#0284c7;color:#fff;text-decoration:none;cursor:pointer}.danger{background:#dc2626}table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:12px;border-bottom:1px solid #e2e8f0;vertical-align:top}.muted{color:#64748b}.flash{padding:12px;background:#dcfce7;color:#166534;border-radius:8px;margin:12px 0}.error{padding:12px;background:#fee2e2;color:#991b1b;border-radius:8px;margin:12px 0}.actions{display:flex;gap:8px;align-items:center}.actions form{margin:0}.pagination{margin-top:20px}
    </style>
</head>
<body><main class="wrap">
    <header><div><h1>Kelola Paket Wisata</h1><p class="muted">CRUD paket wisata Myhink Travel menggunakan Laravel.</p></div><a class="btn" href="{{ route('packages.create') }}">+ Tambah Paket</a></header>
    @if(session('success'))<div class="flash">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="error">{{ session('error') }}</div>@endif
    <table><thead><tr><th>No</th><th>Nama paket</th><th>Kategori</th><th>Harga</th><th>Deskripsi</th><th>Foto</th><th>Aksi</th></tr></thead><tbody>
    @forelse($packages as $package)
        <tr><td>{{ $packages->firstItem() + $loop->index }}</td><td><strong>{{ $package->name ?? $package->title }}</strong>@if($package->destination)<br><small class="muted">{{ $package->destination }}</small>@endif</td><td>{{ $package->category?->name ?? '-' }}</td><td>Rp {{ number_format((float)$package->price, 0, ',', '.') }}</td><td>{{ $package->description }}</td><td>@if($package->image_path)<a href="{{ str_starts_with($package->image_path, 'uploads/') ? asset('../'.$package->image_path) : asset('storage/'.$package->image_path) }}" target="_blank">Lihat foto</a>@else-@endif</td><td><div class="actions"><a class="btn" href="{{ route('packages.edit', $package) }}">Edit</a><form method="post" action="{{ route('packages.destroy', $package) }}" onsubmit="return confirm('Hapus paket ini?')">@csrf @method('DELETE')<button class="btn danger">Hapus</button></form></div></td></tr>
    @empty<tr><td colspan="7">Belum ada paket wisata.</td></tr>@endforelse
    </tbody></table><div class="pagination">{{ $packages->links() }}</div>
</main></body></html>
