<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Paket Wisata - Myhink Travel</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f8fafc; color: #0f172a; display: flex; min-height: 100vh; }
        a { text-decoration: none; color: inherit; }

        /* Sidebar */
        .sidebar { width: 240px; background: #fff; border-right: 1px solid #e2e8f0; padding: 24px 16px; display: flex; flex-direction: column; justify-content: space-between; }
        .brand { display: flex; align-items: center; gap: 10px; padding: 0 8px 24px; }
        .brand-icon { width: 34px; height: 34px; border-radius: 10px; background: #0ea5e9; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; }
        .brand-text strong { display: block; font-size: 15px; }
        .brand-text span { font-size: 10px; letter-spacing: 1px; color: #64748b; font-weight: 700; }
        .menu-label { font-size: 11px; font-weight: 700; color: #94a3b8; letter-spacing: 1px; padding: 0 12px 10px; }
        .nav-item { display: flex; align-items: center; justify-content: space-between; padding: 10px 12px; border-radius: 10px; font-size: 14px; font-weight: 500; color: #475569; margin-bottom: 4px; }
        .nav-item:hover { background: #f1f5f9; color: #0f172a; }
        .nav-item.active { background: #e0f2fe; color: #0284c7; font-weight: 600; }
        .nav-badge { background: #0ea5e9; color: #fff; font-size: 11px; font-weight: 700; padding: 2px 7px; border-radius: 999px; }
        .promo-box { background: #0f172a; color: #fff; padding: 16px; border-radius: 12px; font-size: 12px; }
        .promo-box strong { display: block; margin-bottom: 4px; font-size: 13px; }
        .promo-box p { color: #94a3b8; line-height: 1.4; }

        /* Main */
        .main { flex: 1; display: flex; flex-direction: column; }
        .topbar { background: #fff; border-bottom: 1px solid #e2e8f0; padding: 14px 28px; display: flex; justify-content: space-between; align-items: center; gap: 16px; }
        .user-info { display: flex; align-items: center; gap: 12px; font-size: 13px; }
        .avatar { width: 34px; height: 34px; border-radius: 50%; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-weight: 700; }
        .btn-logout { padding: 7px 12px; border: 1px solid #e2e8f0; border-radius: 8px; background: #fff; cursor: pointer; font-size: 12px; font-weight: 600; color: #dc2626; }

        .content { padding: 28px; max-width: 1200px; width: 100%; margin: 0 auto; }
        .page-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px; }
        .page-head h1 { font-size: 24px; font-weight: 800; }
        .page-head p { font-size: 13px; color: #64748b; margin-top: 2px; }
        .head-actions { display: flex; gap: 10px; }
        .btn-primary { padding: 10px 18px; border-radius: 10px; background: #0ea5e9; color: #fff; font-size: 14px; font-weight: 600; border: 0; cursor: pointer; }
        .btn-ghost { padding: 10px 18px; border-radius: 10px; background: #fff; border: 1px solid #e2e8f0; color: #0f766e; font-size: 14px; font-weight: 600; }

        /* Alerts */
        .alert { padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; font-size: 13px; font-weight: 600; }
        .alert.success { background: #dcfce7; color: #166534; }
        .alert.error { background: #fee2e2; color: #991b1b; }

        /* Toolbar */
        .toolbar { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 18px; flex-wrap: wrap; }
        .search { width: 300px; padding: 10px 14px; border: 1px solid #e2e8f0; border-radius: 10px; background: #fff; font-size: 13px; font-family: inherit; }

        /* Card grid */
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 18px; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; display: flex; flex-direction: column; transition: box-shadow .15s, transform .15s; }
        .card:hover { box-shadow: 0 8px 24px rgba(15,23,42,.08); transform: translateY(-2px); }
        .card-photo { height: 150px; background: linear-gradient(135deg, #0ea5e9, #0f766e); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 34px; font-weight: 800; position: relative; }
        .card-photo img { width: 100%; height: 100%; object-fit: cover; }
        .cat-chip { position: absolute; top: 12px; left: 12px; background: rgba(15,23,42,.65); color: #fff; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 999px; backdrop-filter: blur(4px); }
        .card-body { padding: 16px 18px; flex: 1; display: flex; flex-direction: column; gap: 8px; }
        .card-body h3 { font-size: 16px; font-weight: 700; }
        .card-desc { font-size: 13px; color: #64748b; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .card-meta { display: flex; gap: 14px; font-size: 12px; color: #475569; margin-top: 2px; }
        .card-meta span { display: flex; align-items: center; gap: 5px; }
        .card-footer { display: flex; justify-content: space-between; align-items: center; padding: 14px 18px; border-top: 1px solid #f1f5f9; background: #fcfcfd; }
        .price { font-size: 16px; font-weight: 800; color: #0284c7; }
        .card-actions { display: flex; gap: 8px; }
        .btn-sm { padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 600; border: 1px solid #e2e8f0; background: #fff; color: #475569; cursor: pointer; }
        .btn-danger { color: #dc2626; }

        .empty { background: #fff; border: 1px dashed #cbd5e1; border-radius: 14px; padding: 48px; text-align: center; color: #64748b; font-size: 14px; }
        .pagination { margin-top: 24px; }
        .pagination a, .pagination span { padding: 7px 12px; border: 1px solid #e2e8f0; border-radius: 8px; background: #fff; font-size: 13px; margin-right: 4px; display: inline-block; }
        .pagination .active span { background: #0ea5e9; color: #fff; border-color: #0ea5e9; }

        @media (max-width: 900px) { .sidebar { display: none; } }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div>
            <a href="{{ url('/') }}" class="brand">
                <div class="brand-icon">M</div>
                <div class="brand-text">
                    <strong>Myhink Travel</strong>
                    <span>OPERATIONS</span>
                </div>
            </a>
            <div class="menu-label">WORKSPACE</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-item"><span>Dashboard</span></a>
            <a href="{{ route('packages.index') }}" class="nav-item active"><span>Tour Packages</span><span class="nav-badge">{{ $packages->total() }}</span></a>
            <a href="{{ route('admin.blog.index') }}" class="nav-item"><span>Travel Blog</span></a>
            <a href="{{ route('packages.pdf') }}" target="_blank" class="nav-item"><span>Cetak Laporan PDF</span></a>
            <a href="{{ url('/') }}" class="nav-item"><span>Lihat Website</span></a>
        </div>
        <div class="promo-box">
            <strong>Admin Mode Active</strong>
            <p>Kelola paket wisata, transaksi, dan laporan PDF dalam satu tempat.</p>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <div style="font-size:14px; font-weight:600; color:#475569;">Kelola Paket Wisata</div>
            <div class="user-info">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div>
                    <strong style="display:block;">{{ auth()->user()->name }}</strong>
                    <span style="font-size:11px; color:#64748b;">{{ ucfirst(auth()->user()->role) }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            </div>
        </header>

        <main class="content">
            <div class="page-head">
                <div>
                    <h1>Tour Packages</h1>
                    <p>{{ $packages->total() }} paket wisata terdaftar &middot; {{ now()->translatedFormat('l, d F Y') }}</p>
                </div>
                <div class="head-actions">
                    <a class="btn-ghost" href="{{ route('packages.pdf') }}" target="_blank">Cetak PDF</a>
                    <a class="btn-primary" href="{{ route('packages.create') }}">+ Tambah Paket</a>
                </div>
            </div>

            @if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert error">{{ session('error') }}</div>@endif

            <div class="toolbar">
                <form method="GET" style="margin:0;">
                    <input class="search" type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama paket atau destinasi...">
                </form>
            </div>

            @if($packages->isEmpty())
                <div class="empty">Belum ada paket wisata. Klik <strong>+ Tambah Paket</strong> untuk membuat paket pertama.</div>
            @else
                <section class="grid">
                    @forelse($packages as $package)
                        <article class="card">
                            <div class="card-photo">
                                <span class="cat-chip">{{ $package->category?->name ?? 'Paket Wisata' }}</span>
                                @if($package->image_path)
                                    <img src="{{ str_starts_with($package->image_path, 'uploads/') ? asset('../'.$package->image_path) : asset('storage/'.$package->image_path) }}" alt="{{ $package->name ?? $package->title }}">
                                @else
                                    {{ strtoupper(substr($package->name ?? $package->title ?? 'P', 0, 2)) }}
                                @endif
                            </div>
                            <div class="card-body">
                                <h3>{{ $package->name ?? $package->title }}</h3>
                                <p class="card-desc">{{ $package->description }}</p>
                                <div class="card-meta">
                                    @if($package->destination)<span>&#128205; {{ $package->destination }}</span>@endif
                                    @if(isset($package->duration_days))<span>&#128337; {{ $package->duration_days }} hari</span>@endif
                                    @if(isset($package->quota))<span>&#128101; kuota {{ $package->quota }}</span>@endif
                                </div>
                            </div>
                            <div class="card-footer">
                                <span class="price">Rp {{ number_format((float)$package->price, 0, ',', '.') }}</span>
                                <div class="card-actions">
                                    <a class="btn-sm" href="{{ route('packages.edit', $package) }}">Edit</a>
                                    <form method="post" action="{{ route('packages.destroy', $package) }}" onsubmit="return confirm('Hapus paket ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </section>
            @endif

            <div class="pagination">{{ $packages->appends(request()->query())->links() }}</div>
        </main>
    </div>
</body>
</html>
