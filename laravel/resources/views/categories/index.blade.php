<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kategori Paket - Myhink Travel</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f8fafc; color: #0f172a; padding: 28px; }
        a { text-decoration: none; color: inherit; }
        .container { max-width: 900px; margin: 0 auto; }
        .page-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .page-head h1 { font-size: 24px; font-weight: 800; }
        .btn-primary { padding: 10px 18px; border-radius: 10px; background: #0ea5e9; color: #fff; font-size: 14px; font-weight: 600; }
        .btn-back { display: inline-block; margin-bottom: 16px; font-size: 13px; color: #0ea5e9; font-weight: 600; }
        .panel { background: #fff; border-radius: 14px; border: 1px solid #e2e8f0; padding: 20px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { text-align: left; color: #94a3b8; font-size: 11px; text-transform: uppercase; padding: 10px 8px; border-bottom: 1px solid #f1f5f9; }
        td { padding: 12px 8px; border-bottom: 1px solid #f1f5f9; }
        .btn-sm { padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 600; border: 1px solid #e2e8f0; background: #fff; color: #475569; }
        .btn-danger { color: #dc2626; }
        .status { padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 600; }
        .status.on { background: #dcfce7; color: #166534; }
        .status.off { background: #fee2e2; color: #991b1b; }
        .alert { padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-size: 13px; font-weight: 600; }
        .alert.success { background: #dcfce7; color: #166534; }
        .alert.error { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('admin.dashboard') }}" class="btn-back">&larr; Kembali ke Dashboard</a>
        <div class="page-head">
            <h1>Kategori Paket</h1>
            <a href="{{ route('categories.create') }}" class="btn-primary">+ Tambah Kategori</a>
        </div>

        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        <div class="panel">
            <table>
                <thead>
                    <tr><th>Nama</th><th>Jumlah Paket</th><th>Status</th><th style="width:160px;">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td><strong>{{ $category->name }}</strong></td>
                            <td>{{ $category->packages_count }}</td>
                            <td><span class="status {{ $category->is_active ? 'on' : 'off' }}">{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td>
                                <a href="{{ route('categories.edit', $category) }}" class="btn-sm">Edit</a>
                                <form method="POST" action="{{ route('categories.destroy', $category) }}" style="display:inline;" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="text-align:center; color:#64748b;">Belum ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:16px;">{{ $categories->links() }}</div>
    </div>
</body>
</html>
