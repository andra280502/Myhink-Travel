<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Travel Blog - Myhink Travel</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #0f172a; background: #f8fafc; line-height: 1.7; }
        a { text-decoration: none; color: inherit; }
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 16px 6%; background: #fff; border-bottom: 1px solid #e2e8f0; }
        .brand { display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 18px; }
        .brand-icon { width: 32px; height: 32px; border-radius: 8px; background: #0ea5e9; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; }
        .nav-links { display: flex; gap: 28px; font-size: 14px; font-weight: 500; color: #475569; }
        .nav-links a:hover { color: #0ea5e9; }
        .btn-outline { padding: 8px 18px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; font-weight: 600; }
        .hero { background: #0b1324; color: #fff; padding: 56px 6%; text-align: center; }
        .hero h1 { font-size: 34px; font-weight: 800; margin-bottom: 10px; }
        .hero p { color: #cbd5e1; max-width: 640px; margin: 0 auto; font-size: 15px; }
        .container { max-width: 900px; margin: 40px auto; padding: 0 20px; }
        .post { background: #fff; padding: 28px; border-radius: 16px; border: 1px solid #e2e8f0; margin-bottom: 20px; }
        .post-meta { font-size: 12px; color: #64748b; margin-bottom: 8px; }
        .post h2 { font-size: 22px; margin-bottom: 10px; color: #0f172a; }
        .post p { font-size: 15px; color: #475569; white-space: pre-line; }
        .empty { background: #fff; padding: 40px; border-radius: 16px; border: 1px solid #e2e8f0; text-align: center; color: #64748b; }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ url('/') }}" class="brand">
            <span class="brand-icon">M</span>
            <span>Myhink Travel</span>
        </a>
        <div class="nav-links">
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/#destinations') }}">Destinations</a>
            <a href="{{ url('/#rentals') }}">Rentals</a>
            <a href="{{ route('about') }}">About Us</a>
        </div>
        <a href="{{ route('login') }}" class="btn-outline">Login</a>
    </nav>

    <section class="hero">
        <h1>Travel Blog</h1>
        <p>Artikel, inspirasi destinasi, dan informasi terbaru dari tim Myhink Travel.</p>
    </section>

    <main class="container">
        @forelse($posts as $post)
            <article class="post">
                <div class="post-meta">Diposting oleh <strong>{{ $post->author?->name ?? 'Admin' }}</strong> &middot; {{ $post->created_at->format('d M Y') }}</div>
                <h2>{{ $post->title }}</h2>
                <p>{{ $post->content }}</p>
            </article>
        @empty
            <div class="empty">
                <h3>Belum ada artikel Travel Blog</h3>
                <p style="margin-top:6px;">Admin belum mempublikasikan artikel. Silakan cek kembali nanti.</p>
            </div>
        @endforelse
    </main>
</body>
</html>
