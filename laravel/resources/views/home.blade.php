<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Myhink Travel - Explore the World with Us</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #0f172a; background: #fff; line-height: 1.5; }
        a { text-decoration: none; color: inherit; }

        /* Navbar */
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 16px 6%; background: #fff; border-bottom: 1px solid #f1f5f9; position: sticky; top: 0; z-index: 50; }
        .brand { display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 18px; color: #0f172a; }
        .brand-icon { width: 32px; height: 32px; border-radius: 8px; background: #0ea5e9; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; }
        .nav-links { display: flex; gap: 28px; font-size: 14px; font-weight: 500; color: #475569; }
        .nav-links a:hover, .nav-links a.active { color: #0ea5e9; }
        .nav-actions { display: flex; gap: 10px; align-items: center; }
        .btn-outline { padding: 8px 18px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; font-weight: 600; color: #0f172a; }
        .btn-outline:hover { background: #f8fafc; }
        .btn-primary { padding: 10px 22px; border-radius: 999px; background: #0ea5e9; color: #fff; font-size: 14px; font-weight: 600; display: inline-block; }
        .btn-primary:hover { background: #0284c7; }

        /* Hero */
        .hero { position: relative; min-height: 460px; display: flex; align-items: center; justify-content: center; text-align: center; color: #fff; padding: 60px 20px; background: linear-gradient(rgba(15, 23, 42, 0.45), rgba(15, 23, 42, 0.55)), url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat; }
        .hero-content { max-width: 720px; }
        .hero-tag { font-size: 11px; letter-spacing: 2px; text-transform: uppercase; opacity: 0.9; margin-bottom: 12px; }
        .hero h1 { font-size: 46px; font-weight: 800; margin-bottom: 14px; line-height: 1.15; }
        .hero p { font-size: 16px; opacity: 0.9; margin-bottom: 28px; }
        .hero-btns { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
        .btn-glass { padding: 10px 22px; border-radius: 999px; border: 1px solid rgba(255,255,255,0.6); color: #fff; font-size: 14px; font-weight: 600; background: rgba(255,255,255,0.1); }

        /* Stats */
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px; padding: 36px 6%; background: #fff; border-bottom: 1px solid #f1f5f9; text-align: center; }
        .stat-num { font-size: 28px; font-weight: 800; color: #0f172a; }
        .stat-label { font-size: 13px; color: #64748b; margin-top: 4px; }

        /* Destinations */
        .section { padding: 64px 6%; background: #f8fafc; }
        .section-tag { font-size: 11px; font-weight: 700; letter-spacing: 1.5px; color: #0ea5e9; text-transform: uppercase; margin-bottom: 6px; }
        .section-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 20px; margin-bottom: 32px; flex-wrap: wrap; }
        .section-head h2 { font-size: 30px; font-weight: 800; }
        .section-head p { color: #64748b; max-width: 520px; font-size: 14px; margin-top: 6px; }
        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; }
        .card { background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.06); display: flex; flex-direction: column; }
        .card-img { width: 100%; height: 200px; object-fit: cover; background: #e2e8f0; }
        .card-body { padding: 20px; flex: 1; display: flex; flex-direction: column; }
        .card-meta { display: flex; justify-content: space-between; font-size: 12px; color: #64748b; margin-bottom: 8px; }
        .card-title { font-size: 18px; font-weight: 700; margin-bottom: 6px; }
        .card-desc { font-size: 13px; color: #64748b; margin-bottom: 16px; flex: 1; }
        .card-footer { display: flex; justify-content: space-between; align-items: center; padding-top: 14px; border-top: 1px solid #f1f5f9; }
        .price-label { font-size: 10px; color: #94a3b8; text-transform: uppercase; }
        .price-val { font-size: 18px; font-weight: 800; color: #0ea5e9; }
        .view-link { font-size: 13px; font-weight: 600; color: #0f172a; }

        /* Footer */
        footer { background: #0b1324; color: #cbd5e1; padding: 56px 6% 28px; }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1.5fr; gap: 32px; margin-bottom: 40px; }
        .footer-grid h4 { color: #fff; font-size: 14px; margin-bottom: 14px; }
        .footer-grid p, .footer-grid li { font-size: 13px; color: #94a3b8; list-style: none; margin-bottom: 8px; }
        .newsletter { display: flex; gap: 8px; margin-top: 10px; }
        .newsletter input { flex: 1; padding: 10px 14px; border-radius: 999px; border: 1px solid #334155; background: #1e293b; color: #fff; font-size: 13px; }
        .newsletter button { width: 38px; height: 38px; border-radius: 50%; border: 0; background: #0ea5e9; color: #fff; cursor: pointer; font-weight: 700; }
        .footer-bottom { border-top: 1px solid #1e293b; padding-top: 20px; display: flex; justify-content: space-between; font-size: 12px; color: #64748b; flex-wrap: wrap; gap: 10px; }
        @media (max-width: 768px) { .footer-grid { grid-template-columns: 1fr; } .nav-links { display: none; } .hero h1 { font-size: 32px; } }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ url('/') }}" class="brand">
            <span class="brand-icon">M</span>
            <span>Myhink Travel</span>
        </a>
        <div class="nav-links">
            <a href="{{ url('/') }}" class="active">Home</a>
            <a href="#destinations">Destinations</a>
            <a href="#rentals">Rentals</a>
            <a href="{{ route('about') }}">About Us</a>
        </div>
        <div class="nav-actions">
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('packages.index') }}" class="btn-outline">Kelola Paket</a>
                @else
                    <a href="{{ route('my-bookings.index') }}" class="btn-outline">Paket Saya</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn-outline" style="cursor:pointer;background:#fff;">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-outline">Login</a>
            @endauth
        </div>
    </nav>

    <section class="hero">
        <div class="hero-content">
            <div class="hero-tag">Explore The Unexplored</div>
            <h1>Explore the World with Us</h1>
            <p>Discover curated boutique getaways, spectacular hidden paths, and tailor-made travel packages designed around your life.</p>
            <div class="hero-btns">
                <a href="#destinations" class="btn-primary">Book Now</a>
            </div>
        </div>
    </section>

    <section class="stats">
        <div><div class="stat-num">15k+</div><div class="stat-label">Happy Travelers</div></div>
        <div><div class="stat-num">250+</div><div class="stat-label">Boutique Destinations</div></div>
        <div><div class="stat-num">4.9/5</div><div class="stat-label">Averaged Customer Rating</div></div>
        <div><div class="stat-num">24/7</div><div class="stat-label">Dedicated Concierge Support</div></div>
    </section>

    <section class="section" id="destinations">
        <div class="section-tag">Inspirational Escapes</div>
        <div class="section-head">
            <div>
                <h2>Popular Destinations</h2>
                <p>Handpicked travel destinations chosen for their exceptional history, stunning scenery, and premium accommodation standards.</p>
            </div>
            <a href="{{ route('catalog') }}" class="btn-primary">Lihat Semua Paket</a>
        </div>

        <div class="cards">
            @forelse($destinations as $package)
                <article class="card">
                    @php
                        $destinationPhotos = [
                            'https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=800&q=80',
                            'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80',
                            'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=800&q=80',
                            'https://images.unsplash.com/photo-1512100356356-de1b84283e18?auto=format&fit=crop&w=800&q=80',
                            'https://images.unsplash.com/photo-1439066615861-d1af74d74000?auto=format&fit=crop&w=800&q=80',
                        ];
                        $imgUrl = $package->image_path
                            ? (str_starts_with($package->image_path, 'uploads/') ? asset('../'.$package->image_path) : asset('storage/'.$package->image_path))
                            : $destinationPhotos[$package->id % count($destinationPhotos)];
                    @endphp
                    <img class="card-img" src="{{ $imgUrl }}" alt="{{ $package->name ?? $package->title }}">
                    <div class="card-body">
                        <div class="card-meta">
                            <span>{{ $package->category?->name ?? 'Travel Package' }}</span>
                            <span>★ 4.9</span>
                        </div>
                        <h3 class="card-title">{{ $package->name ?? $package->title }}</h3>
                        <p class="card-desc">{{ \Illuminate\Support\Str::limit($package->description, 90) }}</p>
                        <div class="card-footer">
                            <div>
                                <div class="price-label">Starting From</div>
                                <div class="price-val">Rp {{ number_format((float) $package->price, 0, ',', '.') }}</div>
                            </div>
                            @auth
                                @if(auth()->user()->role === 'customer')
                                    <form method="POST" action="{{ route('packages.book', $package) }}" style="margin:0;">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <input type="hidden" name="travel_date" value="{{ now()->addDays(7)->toDateString() }}">
                                        <button type="submit" class="btn-primary" style="border:0; cursor:pointer; padding:8px 14px; font-size:12px;">Beli Paket</button>
                                    </form>
                                @else
                                    <a href="{{ route('packages.edit', $package) }}" class="view-link">Edit Paket &rsaquo;</a>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="view-link">View Tour &rsaquo;</a>
                            @endauth
                        </div>
                    </div>
                </article>
            @empty
                <p>Belum ada paket destinasi wisata.</p>
            @endforelse
        </div>
    </section>

    @if($rentals->isNotEmpty())
    <section class="section" id="rentals" style="background:#fff;">
        <div class="section-tag">Fleet &amp; Transport</div>
        <div class="section-head">
            <div>
                <h2>Rental Armada</h2>
                <p>Pilihan kendaraan nyaman dengan supir berpengalaman untuk perjalanan Anda.</p>
            </div>
        </div>

        <div class="cards">
            @foreach($rentals as $package)
                <article class="card">
                    @php
                        $rentalPhotos = [
                            'https://images.unsplash.com/photo-1549317661-bd82c8ce0729?auto=format&fit=crop&w=800&q=80',
                            'https://images.unsplash.com/photo-1570125909232-eb263c188f7e?auto=format&fit=crop&w=800&q=80',
                            'https://images.unsplash.com/photo-1600661653561-629509216228?auto=format&fit=crop&w=800&q=80',
                        ];
                        $imgUrl = $package->image_path
                            ? (str_starts_with($package->image_path, 'uploads/') ? asset('../'.$package->image_path) : asset('storage/'.$package->image_path))
                            : $rentalPhotos[$package->id % count($rentalPhotos)];
                    @endphp
                    <img class="card-img" src="{{ $imgUrl }}" alt="{{ $package->name ?? $package->title }}">
                    <div class="card-body">
                        <div class="card-meta">
                            <span>{{ $package->category?->name ?? 'Rental Armada' }}</span>
                            <span>★ 4.9</span>
                        </div>
                        <h3 class="card-title">{{ $package->name ?? $package->title }}</h3>
                        <p class="card-desc">{{ \Illuminate\Support\Str::limit($package->description, 90) }}</p>
                        <div class="card-footer">
                            <div>
                                <div class="price-label">Starting From</div>
                                <div class="price-val">Rp {{ number_format((float) $package->price, 0, ',', '.') }}</div>
                            </div>
                            @auth
                                @if(auth()->user()->role === 'customer')
                                    <form method="POST" action="{{ route('packages.book', $package) }}" style="margin:0;">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <input type="hidden" name="travel_date" value="{{ now()->addDays(7)->toDateString() }}">
                                        <button type="submit" class="btn-primary" style="border:0; cursor:pointer; padding:8px 14px; font-size:12px;">Sewa Sekarang</button>
                                    </form>
                                @else
                                    <a href="{{ route('packages.edit', $package) }}" class="view-link">Edit Rental &rsaquo;</a>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="view-link">Sewa Sekarang &rsaquo;</a>
                            @endauth
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
    @endif

    <footer id="about">
        <div class="footer-grid">
            <div>
                <div class="brand" style="color:#fff; margin-bottom:12px;">
                    <span class="brand-icon">M</span>
                    <span>Myhink Travel</span>
                </div>
                <p>Transforming travel dreams into carefully curated reality. Experience pristine nature, unique local cultures, and absolute luxury.</p>
            </div>
            <div>
                <h4>Top Destinations</h4>
                <ul>
                    @forelse($packages->take(4) as $pkg)
                        <li><a href="#destinations">{{ $pkg->name ?? $pkg->title }}</a></li>
                    @empty
                        <li>Belum ada destinasi</li>
                    @endforelse
                </ul>
            </div>
            <div>
                <h4>Our Company</h4>
                <ul>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('info.show', 'careers') }}">Careers</a></li>
                    <li><a href="{{ route('info.show', 'tour-guides') }}">Tour Guides</a></li>
                    <li><a href="{{ route('blog.index') }}">Travel Blog</a></li>
                </ul>
            </div>
            <div>
                <h4>Stay Connected</h4>
                <p>Join our mailing list to receive secret deals and curated travel inspiration.</p>
                <form class="newsletter" onsubmit="event.preventDefault(); alert('Terima kasih! Email Anda telah terdaftar di newsletter Myhink Travel.'); this.reset();">
                    <input type="email" placeholder="your.email@domain.com" required>
                    <button type="submit">&rarr;</button>
                </form>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} Myhink Travel Ltd. All rights reserved.</span>
            <span><a href="{{ route('info.show', 'privacy-policy') }}">Privacy Policy</a> &middot; <a href="{{ route('info.show', 'terms-of-service') }}">Terms of Service</a> &middot; <a href="{{ route('info.show', 'cookies') }}">Cookies</a></span>
        </div>
    </footer>
</body>
</html>
