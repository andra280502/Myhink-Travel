<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Travel Blog - Myhink Travel</title>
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

        /* Layout */
        .grid { display: grid; grid-template-columns: 1fr 2fr; gap: 20px; align-items: start; }
        .panel { background: #fff; border-radius: 14px; border: 1px solid #e2e8f0; padding: 20px; }
        .panel-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .panel-head h2 { font-size: 16px; font-weight: 700; }

        /* Form */
        label { display: block; font-size: 13px; font-weight: 600; margin: 14px 0 6px; }
        label:first-of-type { margin-top: 0; }
        input, textarea { width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 14px; font-family: inherit; background: #f8fafc; }
        input:focus, textarea:focus { outline: none; border-color: #0ea5e9; background: #fff; }

        /* Post list */
        .post-item { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; padding: 16px 0; border-bottom: 1px solid #f1f5f9; }
        .post-item:last-child { border-bottom: 0; }
        .post-title { font-size: 15px; font-weight: 700; }
        .post-date { font-size: 12px; color: #64748b; margin: 4px 0; }
        .post-excerpt { font-size: 13px; color: #475569; line-height: 1.5; }
        .post-chip { display: inline-block; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 999px; background: #e0f2fe; color: #0284c7; margin-bottom: 6px; }
        .btn-sm { padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 600; border: 1px solid #e2e8f0; background: #fff; color: #dc2626; cursor: pointer; }
        .empty { background: #fff; border: 1px dashed #cbd5e1; border-radius: 14px; padding: 40px; text-align: center; color: #64748b; font-size: 14px; }

        @media (max-width: 900px) { .sidebar { display: none; } .grid { grid-template-columns: 1fr; } }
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
            <a href="{{ route('packages.index') }}" class="nav-item"><span>Tour Packages</span></a>
            <a href="{{ route('admin.blog.index') }}" class="nav-item active"><span>Travel Blog</span><span class="nav-badge">{{ $posts->count() }}</span></a>
            <a href="{{ route('packages.pdf') }}" target="_blank" class="nav-item"><span>Cetak Laporan PDF</span></a>
            <a href="{{ route('blog.index') }}" target="_blank" class="nav-item"><span>Lihat Blog Publik</span></a>
            <a href="{{ url('/') }}" class="nav-item"><span>Lihat Website</span></a>
        </div>
        <div class="promo-box">
            <strong>Admin Mode Active</strong>
            <p>Kelola paket wisata, transaksi, dan laporan PDF dalam satu tempat.</p>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <div style="font-size:14px; font-weight:600; color:#475569;">Kelola Travel Blog</div>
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
                    <h1>Travel Blog</h1>
                    <p>{{ $posts->count() }} artikel terpublikasi &middot; {{ now()->translatedFormat('l, d F Y') }}</p>
                </div>
                <div class="head-actions">
                    <a href="{{ route('blog.index') }}" target="_blank" class="btn-ghost">Lihat Blog Publik</a>
                </div>
            </div>

            @if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif

            <section class="grid">
                <div class="panel">
                    <div class="panel-head">
                        <h2>Buat Postingan Baru</h2>
                    </div>
                    <form method="POST" action="{{ route('admin.blog.store') }}">
                        @csrf
                        <label for="title">Judul Artikel</label>
                        <input id="title" type="text" name="title" placeholder="Contoh: 5 Tips Liburan Hemat ke Nusa Penida" required value="{{ old('title') }}">

                        <label for="content">Isi Artikel</label>
                        <textarea id="content" name="content" rows="7" placeholder="Tulis artikel perjalanan di sini..." required>{{ old('content') }}</textarea>

                        <button type="submit" class="btn-primary" style="margin-top:16px;">Publikasikan Artikel</button>
                    </form>
                </div>

                <div>
                    @if($posts->isEmpty())
                        <div class="empty">Belum ada artikel yang dipublikasikan. Tulis artikel pertama lewat form di samping.</div>
                    @else
                        <div class="panel">
                            <div class="panel-head">
                                <h2>Daftar Artikel</h2>
                                <span style="font-size:12px; color:#94a3b8; font-weight:600;">{{ $posts->count() }} artikel</span>
                            </div>
                            @forelse($posts as $post)
                                <div class="post-item">
                                    <div>
                                        <span class="post-chip">{{ $post->author?->name ?? 'Admin' }}</span>
                                        <div class="post-title">{{ $post->title }}</div>
                                        <div class="post-date">{{ $post->created_at->translatedFormat('d F Y, H:i') }}</div>
                                        <p class="post-excerpt">{{ \Illuminate\Support\Str::limit($post->content, 180) }}</p>
                                    </div>
                                    <form method="POST" action="{{ route('admin.blog.destroy', $post) }}" onsubmit="return confirm('Hapus artikel ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-sm">Hapus</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>
        </main>
    </div>
</body>
</html>
