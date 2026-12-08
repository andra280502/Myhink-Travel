<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $page['title'] }} - Myhink Travel</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #0f172a; background: #f8fafc; line-height: 1.7; }
        a { text-decoration: none; color: inherit; }

        /* Navbar */
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 16px 6%; background: rgba(255,255,255,.92); backdrop-filter: blur(8px); border-bottom: 1px solid #e2e8f0; position: sticky; top: 0; z-index: 50; }
        .brand { display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 18px; }
        .brand-icon { width: 32px; height: 32px; border-radius: 8px; background: linear-gradient(135deg, #0ea5e9, #0284c7); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; box-shadow: 0 4px 10px rgba(14,165,233,.35); }
        .nav-links { display: flex; gap: 28px; font-size: 14px; font-weight: 500; color: #475569; }
        .nav-links a:hover { color: #0ea5e9; }
        .btn-outline { padding: 9px 20px; border: 1px solid #cbd5e1; border-radius: 999px; font-size: 14px; font-weight: 600; transition: all .2s; }
        .btn-outline:hover { border-color: #0ea5e9; color: #0ea5e9; }

        /* Hero */
        .hero { color: #fff; padding: 96px 6% 120px; text-align: center; background: linear-gradient(rgba(11, 19, 36, 0.78), rgba(11, 19, 36, 0.92)), url('https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat; }
        .hero-tag { display: inline-block; padding: 6px 16px; border-radius: 999px; background: rgba(14, 165, 233, 0.15); border: 1px solid rgba(14, 165, 233, 0.45); color: #7dd3fc; font-size: 11px; font-weight: 700; letter-spacing: 2px; margin-bottom: 16px; }
        .hero h1 { font-size: clamp(30px, 4.5vw, 44px); font-weight: 800; margin-bottom: 12px; letter-spacing: -0.5px; }
        .hero p { color: #cbd5e1; max-width: 620px; margin: 0 auto; font-size: 15px; }

        /* Content */
        .container { max-width: 900px; margin: -44px auto 0; padding: 0 20px 72px; position: relative; z-index: 10; }
        .panel { background: #fff; padding: 36px; border-radius: 18px; border: 1px solid #e2e8f0; box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06); }
        .panel h2 { font-size: 22px; font-weight: 800; margin-bottom: 12px; }
        .panel p { font-size: 15px; color: #475569; }
        .back { display: inline-block; margin-top: 20px; color: #0ea5e9; font-weight: 700; font-size: 14px; }
        .back:hover { text-decoration: underline; }

        /* Section extras */
        .section-label { display: inline-block; font-size: 11px; font-weight: 800; letter-spacing: 2px; color: #0284c7; background: #e0f2fe; padding: 5px 14px; border-radius: 999px; margin-bottom: 12px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; margin-top: 18px; }
        .mini-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px; transition: transform .2s, box-shadow .2s; }
        .mini-card:hover { transform: translateY(-3px); box-shadow: 0 10px 24px rgba(15,23,42,.07); }
        .mini-card .icon { font-size: 26px; margin-bottom: 10px; }
        .mini-card b { display: block; font-size: 15px; margin-bottom: 4px; }
        .mini-card span { font-size: 13px; color: #64748b; }

        /* Guide profiles */
        .guides { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-top: 20px; }
        .guide { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px; text-align: center; transition: border-color .2s; }
        .guide:hover { border-color: #7dd3fc; }
        .guide-avatar { width: 64px; height: 64px; border-radius: 50%; margin: 0 auto 12px; background: linear-gradient(135deg, #0ea5e9, #0f766e); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 22px; font-weight: 800; }
        .guide b { display: block; font-size: 15px; }
        .guide .role { font-size: 11px; color: #0284c7; font-weight: 700; letter-spacing: 1px; margin: 2px 0 8px; }
        .guide span { font-size: 13px; color: #64748b; }

        .section { margin-top: 48px; }

        /* Stats */
        .stats { display: flex; gap: 40px; flex-wrap: wrap; justify-content: center; margin-top: 24px; }
        .stat b { display: block; font-size: 26px; font-weight: 800; color: #fff; }
        .stat span { font-size: 11px; color: #94a3b8; letter-spacing: 1px; text-transform: uppercase; }

        /* CTA */
        .cta { background: linear-gradient(135deg, #0ea5e9, #0369a1); color: #fff; padding: 36px 40px; border-radius: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-top: 48px; box-shadow: 0 18px 36px rgba(2,132,199,.25); }
        .cta h3 { font-size: 20px; font-weight: 800; margin-bottom: 4px; }
        .cta p { color: rgba(255,255,255,.9); font-size: 14px; }
        .btn-white { padding: 12px 24px; border-radius: 999px; background: #fff; color: #0284c7; font-weight: 700; font-size: 14px; transition: transform .15s; }
        .btn-white:hover { transform: translateY(-2px); }

        footer { background: #0b1324; color: #94a3b8; text-align: center; padding: 26px 6%; font-size: 13px; margin-top: 24px; }
        footer .foot-brand { color: #fff; font-weight: 700; }

        @media (max-width: 640px) { .hero { padding: 72px 6% 96px; } .panel { padding: 26px; } }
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
            <a href="{{ route('blog.index') }}">Blog</a>
            <a href="{{ route('about') }}">About Us</a>
        </div>
        <div>
            @auth
                <a href="{{ in_array(auth()->user()->role, ['owner', 'admin', 'support']) ? route('admin.dashboard') : route('my-bookings.index') }}" class="btn-outline">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn-outline">Login</a>
            @endauth
        </div>
    </nav>

    <section class="hero">
        <div class="hero-tag">MYHINK TRAVEL</div>
        <h1>{{ $page['title'] }}</h1>
        <p>{{ $page['subtitle'] }}</p>
        @if(isset($page['extra']) && $page['extra'] === 'tour-guides')
            <div class="stats">
                <div class="stat"><b>15+</b><span>Pemandu Lokal</span></div>
                <div class="stat"><b>5 Tahun</b><span>Rata-rata Pengalaman</span></div>
                <div class="stat"><b>100%</b><span>Bersertifikat</span></div>
            </div>
        @endif
    </section>

    <main class="container">
        <div class="panel">
            <span class="section-label">SEKILAS</span>
            <h2>{{ $page['heading'] }}</h2>
            <p>{{ $page['body'] }}</p>

            @if(isset($page['extra']) && $page['extra'] === 'tour-guides')
                <div class="section">
                    <span class="section-label">KENAPA PEMANDU KAMI BEDA</span>
                    <h2 style="font-size:20px;">Standar Pemandu Myhink Travel</h2>
                    <div class="grid">
                        <div class="mini-card"><div class="icon">&#127891;</div><b>Bersertifikat Resmi</b><span>Semua pemandu memiliki sertifikasi HPI (Himpunan Pemandu Indonesia) dan lulus pelatihan keselamatan.</span></div>
                        <div class="mini-card"><div class="icon">&#127962;&#65039;</div><b>Local Expert</b><span>Datang dari daerah masing-masing, menguasai cerita, sejarah, dan spot tersembunyi yang tidak ada di buku panduan.</span></div>
                        <div class="mini-card"><div class="icon">&#128222;</div><b>Selalu Terjangkau</b><span>Komunikasi sebelum dan selama trip terjaga, respons cepat via grup perjalanan.</span></div>
                        <div class="mini-card"><div class="icon">&#128104;&#8205;&#9877;</div><b>Multibahasa</b><span>Berbahasa Indonesia, Inggris, dan bahasa daerah setempat untuk pengalaman yang lebih dekat.</span></div>
                    </div>
                </div>

                <div class="section">
                    <span class="section-label">TIM PEMANDU</span>
                    <h2 style="font-size:20px;">Berkenalan dengan Pemandu Kami</h2>
                    <div class="guides">
                        <div class="guide"><div class="guide-avatar">B</div><b>Bagas Nugroho</b><div class="role">SENIOR TOUR LEADER</div><span>Spesialis Bromo &amp; Semeru, 7 tahun pengalaman open trip.</span></div>
                        <div class="guide"><div class="guide-avatar">D</div><b>Dewi Anggraini</b><div class="role">CULTURE GUIDE</div><span>Pandai kesejarahan Bali &amp; Yogyakarta, pemandu berbahasa Inggris.</span></div>
                        <div class="guide"><div class="guide-avatar">F</div><b>Fajar Pratama</b><div class="role">ADVENTURE GUIDE</div><span>Ahli trekking Rinjani dan wisata petualangan alam terbuka.</span></div>
                        <div class="guide"><div class="guide-avatar">M</div><b>Maya Sari</b><div class="role">FAMILY TRIP GUIDE</div><span>Spesialis trip keluarga dan edukasi wisata untuk anak-anak.</span></div>
                    </div>
                </div>
            @endif

            <a href="{{ url('/') }}" class="back">&larr; Kembali ke Beranda</a>
        </div>

        <div class="cta">
            <div>
                <h3>Siap Berpetualang Bersama Kami?</h3>
                <p>Lihat paket wisata pilihan dan amankan jadwal perjalanan Anda.</p>
            </div>
            <a href="{{ url('/katalog') }}" class="btn-white">Lihat Katalog &rarr;</a>
        </div>
    </main>

    <footer>
        <span class="foot-brand">Myhink Travel</span> &mdash; &copy; {{ date('Y') }}. All rights reserved.
    </footer>
</body>
</html>
