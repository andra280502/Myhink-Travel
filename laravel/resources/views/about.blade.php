<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About Us - Myhink Travel</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #0f172a; background: #f8fafc; line-height: 1.65; }
        a { text-decoration: none; color: inherit; }

        /* Navbar */
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 16px 6%; background: rgba(255,255,255,.92); backdrop-filter: blur(8px); border-bottom: 1px solid #e2e8f0; position: sticky; top: 0; z-index: 50; }
        .brand { display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 18px; }
        .brand-icon { width: 32px; height: 32px; border-radius: 8px; background: linear-gradient(135deg, #0ea5e9, #0284c7); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; box-shadow: 0 4px 10px rgba(14,165,233,.35); }
        .nav-links { display: flex; gap: 28px; font-size: 14px; font-weight: 500; color: #475569; }
        .nav-links a { position: relative; padding: 4px 0; }
        .nav-links a::after { content: ''; position: absolute; left: 0; bottom: -2px; width: 0; height: 2px; background: #0ea5e9; border-radius: 2px; transition: width .2s; }
        .nav-links a:hover::after { width: 100%; }
        .nav-links a:hover, .nav-links a.active { color: #0ea5e9; }
        .nav-links a.active::after { width: 100%; }
        .btn-outline { padding: 9px 20px; border: 1px solid #cbd5e1; border-radius: 999px; font-size: 14px; font-weight: 600; transition: all .2s; }
        .btn-outline:hover { border-color: #0ea5e9; color: #0ea5e9; }

        /* Hero */
        .hero { padding: 110px 6% 130px; text-align: center; color: #fff; background: linear-gradient(rgba(11, 19, 36, 0.7), rgba(11, 19, 36, 0.88)), url('https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat; }
        .hero-tag { display: inline-block; padding: 6px 16px; border-radius: 999px; background: rgba(14, 165, 233, 0.15); border: 1px solid rgba(14, 165, 233, 0.45); color: #7dd3fc; font-size: 11px; font-weight: 700; letter-spacing: 2px; margin-bottom: 18px; }
        .hero h1 { font-size: clamp(32px, 5vw, 48px); font-weight: 800; margin-bottom: 16px; letter-spacing: -0.5px; }
        .hero h1 em { font-style: normal; color: #38bdf8; }
        .hero p { color: #cbd5e1; max-width: 640px; margin: 0 auto; font-size: 16px; }
        .hero-stats { display: flex; justify-content: center; gap: 48px; margin-top: 44px; flex-wrap: wrap; }
        .stat b { display: block; font-size: 28px; font-weight: 800; color: #fff; }
        .stat span { font-size: 12px; color: #94a3b8; letter-spacing: 1px; text-transform: uppercase; }

        /* Sections */
        .section { max-width: 1100px; margin: 0 auto; padding: 72px 20px 0; }
        .section-label { display: inline-block; font-size: 11px; font-weight: 800; letter-spacing: 2px; color: #0284c7; background: #e0f2fe; padding: 5px 14px; border-radius: 999px; margin-bottom: 14px; }
        .section h2 { font-size: clamp(24px, 3vw, 32px); font-weight: 800; letter-spacing: -0.4px; margin-bottom: 10px; }
        .section .lead { color: #64748b; max-width: 640px; font-size: 15px; }

        /* Cards */
        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 22px; margin-top: 36px; }
        .card { background: #fff; padding: 30px; border-radius: 18px; border: 1px solid #e2e8f0; box-shadow: 0 10px 25px rgba(15, 23, 42, 0.04); transition: transform .2s, box-shadow .2s; }
        .card:hover { transform: translateY(-4px); box-shadow: 0 16px 32px rgba(15, 23, 42, 0.08); }
        .icon-box { width: 46px; height: 46px; border-radius: 12px; background: linear-gradient(135deg, #e0f2fe, #f0f9ff); color: #0284c7; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 16px; }
        .card h3 { font-size: 17px; margin-bottom: 8px; color: #0f172a; }
        .card p { font-size: 14px; color: #64748b; }

        /* Story */
        .story { display: grid; grid-template-columns: 1.1fr 1fr; gap: 44px; align-items: center; }
        .story-img { border-radius: 20px; overflow: hidden; box-shadow: 0 20px 40px rgba(15,23,42,.15); }
        .story-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .story-points { margin-top: 20px; display: grid; gap: 12px; }
        .point { display: flex; gap: 12px; align-items: flex-start; font-size: 14px; color: #475569; }
        .point-icon { flex: none; width: 22px; height: 22px; border-radius: 50%; background: #dcfce7; color: #16a34a; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800; margin-top: 2px; }

        /* Values */
        .values { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 18px; margin-top: 36px; }
        .value { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px; text-align: center; transition: border-color .2s; }
        .value:hover { border-color: #7dd3fc; }
        .value-icon { font-size: 28px; margin-bottom: 10px; }
        .value b { display: block; font-size: 15px; margin-bottom: 6px; }
        .value span { font-size: 13px; color: #64748b; }

        /* Team */
        .team { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 36px; }
        .member { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px; text-align: center; }
        .member-avatar { width: 64px; height: 64px; border-radius: 50%; margin: 0 auto 12px; background: linear-gradient(135deg, #0ea5e9, #0f766e); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 22px; font-weight: 800; }
        .member b { display: block; font-size: 15px; }
        .member span { font-size: 12px; color: #64748b; letter-spacing: .5px; }

        /* CTA */
        .cta-wrap { max-width: 1100px; margin: 72px auto 0; padding: 0 20px; }
        .cta-box { background: linear-gradient(135deg, #0ea5e9, #0369a1); color: #fff; padding: 46px; border-radius: 22px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; box-shadow: 0 20px 40px rgba(2,132,199,.25); position: relative; overflow: hidden; }
        .cta-box::after { content: ''; position: absolute; right: -80px; top: -80px; width: 260px; height: 260px; border-radius: 50%; background: rgba(255,255,255,.08); }
        .cta-box h2 { font-size: 26px; font-weight: 800; margin-bottom: 6px; }
        .cta-box p { color: rgba(255,255,255,0.9); font-size: 14px; }
        .btn-white { padding: 13px 26px; border-radius: 999px; background: #fff; color: #0284c7; font-weight: 700; font-size: 14px; box-shadow: 0 6px 16px rgba(3,105,161,.3); transition: transform .15s; }
        .btn-white:hover { transform: translateY(-2px); }

        /* Footer */
        footer { background: #0b1324; color: #94a3b8; text-align: center; padding: 28px 6%; font-size: 13px; margin-top: 72px; }
        footer .foot-brand { color: #fff; font-weight: 700; }

        @media (max-width: 820px) { .story { grid-template-columns: 1fr; } .hero { padding: 80px 6% 100px; } .hero-stats { gap: 28px; } }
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
            <a href="{{ route('about') }}" class="active">About Us</a>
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
        <div class="hero-tag">ABOUT MYHINK TRAVEL</div>
        <h1>Perjalanan Berkesan, <em>Mulai dari Sini</em></h1>
        <p>Mitra perjalanan terpercaya untuk wisata domestik, private trip, open trip, dan layanan rental armada terbaik di Indonesia.</p>
        <div class="hero-stats">
            <div class="stat"><b>10K+</b><span>Happy Travelers</span></div>
            <div class="stat"><b>50+</b><span>Destinasi</span></div>
            <div class="stat"><b>4.9/5</b><span>Rating Pelanggan</span></div>
            <div class="stat"><b>24/7</b><span>Dukungan Tim</span></div>
        </div>
    </section>

    <main>
        <section class="section">
            <span class="section-label">KENAPA KAMI</span>
            <h2>Semua yang Anda Butuhkan untuk Liburan Impian</h2>
            <p class="lead">Kami percaya liburan terbaik adalah yang bebas repot. Itulah kenapa setiap perjalanan dengan Myhink Travel dikurasi dari awal hingga akhir.</p>
            <div class="cards">
                <div class="card">
                    <div class="icon-box">&#127760;</div>
                    <h3>Visi Kami</h3>
                    <p>Menghadirkan pengalaman liburan yang berkesan, aman, dan nyaman dengan layanan yang terkurasi untuk setiap pelanggan.</p>
                </div>
                <div class="card">
                    <div class="icon-box">&#128663;</div>
                    <h3>Layanan Lengkap</h3>
                    <p>Mulai dari paket wisata alam, wisata keluarga, hingga penyewaan armada dengan supir berpengalaman.</p>
                </div>
                <div class="card">
                    <div class="icon-box">&#128337;</div>
                    <h3>Dukungan 24/7</h3>
                    <p>Tim kami siap membantu perencanaan perjalanan Anda kapan saja sebelum, selama, hingga selesai berwisata.</p>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="story">
                <div class="story-img">
                    <img src="https://images.unsplash.com/photo-1526772662004-7c0cc352e855?auto=format&fit=crop&w=900&q=80" alt="Tim Myhink Travel">
                </div>
                <div>
                    <span class="section-label">CERITA KAMI</span>
                    <h2>Berawal dari Kecintaan pada Indonesia</h2>
                    <p class="lead">Berawal dari kegemaran menjelajah pelosok Indonesia, Myhink Travel tumbuh menjadi penyedia jalan-jalan yang dipercaya ribuan pelanggan. Setiap rute yang kami tawarkan sudah kami coba sendiri.</p>
                    <div class="story-points">
                        <div class="point"><span class="point-icon">&#10003;</span>Itinerary fleksibel &mdash; bisa private trip maupun open trip sesuai gaya liburan Anda.</div>
                        <div class="point"><span class="point-icon">&#10003;</span>Pemandu lokal bersertifikat yang paham budaya dan rute terbaik.</div>
                        <div class="point"><span class="point-icon">&#10003;</span>Armada terawat dan supir berpengalaman untuk kenyamanan perjalanan.</div>
                        <div class="point"><span class="point-icon">&#10003;</span>Harga transparan, tanpa biaya tersembunyi.</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <span class="section-label">NILAI KAMI</span>
            <h2>Prinsip yang Memandu Setiap Perjalanan</h2>
            <div class="values">
                <div class="value"><div class="value-icon">&#128153;</div><b>Aman &amp; Nyaman</b><span>Standar keselamatan adalah prioritas utama di setiap trip.</span></div>
                <div class="value"><div class="value-icon">&#128482;</div><b>Transparan</b><span>Harga dan itinerary jelas sejak awal pemesanan.</span></div>
                <div class="value"><div class="value-icon">&#127759;</div><b>Support Lokal</b><span>Bermitra dengan komunitas dan pemandu wisata lokal.</span></div>
                <div class="value"><div class="value-icon">&#11088;</div><b>Berkualitas</b><span>Akomodasi dan destinasi terkurasi dengan standar tinggi.</span></div>
            </div>
        </section>

        <section class="section">
            <span class="section-label">TIM KAMI</span>
            <h2>Orang-Orang di Balik Perjalanan Anda</h2>
            <div class="team">
                <div class="member"><div class="member-avatar">A</div><b>AndraSP</b><span>FOUNDER & OWNER & SUPPORT</span></div>
                <div class="member"><div class="member-avatar">N</div><b>Nisha Amalia</b><span>OPERATIONS MANAGER & TOUR LEADER</span></div>
            </div>
        </section>

        <div class="cta-wrap">
            <div class="cta-box">
                <div>
                    <h2>Siap Memulai Perjalanan Anda?</h2>
                    <p>Jelajahi destinasi populer dan armada terbaik kami sekarang.</p>
                </div>
                <a href="{{ url('/katalog') }}" class="btn-white">Lihat Paket Wisata &rarr;</a>
            </div>
        </div>
    </main>

    <footer>
        <span class="foot-brand">Myhink Travel</span> &mdash; &copy; {{ date('Y') }}. All rights reserved.
    </footer>
</body>
</html>
