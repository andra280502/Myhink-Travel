<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Semua Paket Wisata &amp; Rental - Myhink Travel</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #0f172a; background: #f8fafc; line-height: 1.5; }
        a { text-decoration: none; color: inherit; }
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 16px 6%; background: #fff; border-bottom: 1px solid #e2e8f0; position: sticky; top: 0; z-index: 50; }
        .brand { display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 18px; }
        .brand-icon { width: 32px; height: 32px; border-radius: 8px; background: #0ea5e9; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; }
        .nav-links { display: flex; gap: 28px; font-size: 14px; font-weight: 500; color: #475569; }
        .nav-links a:hover { color: #0ea5e9; }
        .btn-outline { padding: 8px 18px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; font-weight: 600; }
        .btn-primary { padding: 9px 16px; border-radius: 999px; background: #0ea5e9; color: #fff; font-size: 13px; font-weight: 600; border: 0; cursor: pointer; display: inline-block; }

        .container { max-width: 1120px; margin: 40px auto; padding: 0 20px; }
        .head { display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 16px; margin-bottom: 24px; }
        .head h1 { font-size: 30px; font-weight: 800; }
        .head p { color: #64748b; font-size: 14px; margin-top: 4px; }
        .tabs { display: flex; gap: 8px; flex-wrap: wrap; }
        .tab { padding: 8px 16px; border-radius: 999px; border: 1px solid #cbd5e1; background: #fff; font-size: 13px; font-weight: 600; color: #475569; }
        .tab.active { background: #0ea5e9; border-color: #0ea5e9; color: #fff; }

        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; }
        .card { background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.06); display: flex; flex-direction: column; transition: transform .2s, box-shadow .2s; }
        .card:hover { transform: translateY(-4px); box-shadow: 0 12px 28px rgba(15, 23, 42, 0.1); }
        .card-img { width: 100%; height: 190px; object-fit: cover; background: #e2e8f0; }
        .cat-chip { display: inline-block; padding: 4px 12px; border-radius: 999px; background: #e0f2fe; color: #0284c7; font-size: 11px; font-weight: 700; }
        .card-body { padding: 20px; flex: 1; display: flex; flex-direction: column; }
        .card-meta { display: flex; justify-content: space-between; font-size: 12px; color: #64748b; margin-bottom: 8px; }
        .card-title { font-size: 18px; font-weight: 700; margin-bottom: 6px; }
        .card-desc { font-size: 13px; color: #64748b; margin-bottom: 16px; flex: 1; }
        .card-footer { display: flex; justify-content: space-between; align-items: center; padding-top: 14px; border-top: 1px solid #f1f5f9; }
        .price-val { font-size: 18px; font-weight: 800; color: #0ea5e9; }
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
        <div>
            @auth
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('my-bookings.index') }}" class="btn-outline">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn-outline">Login</a>
            @endauth
        </div>
    </nav>

    <main class="container">
        <div class="head">
            <div>
                <h1>Semua Paket Wisata &amp; Rental</h1>
                <p>Pilih destinasi wisata atau armada rental sesuai kebutuhan perjalanan Anda.</p>
            </div>
            <div class="tabs">
                <a href="{{ route('catalog') }}" class="tab {{ $filter === 'all' ? 'active' : '' }}">Semua</a>
                <a href="{{ route('catalog', ['type' => 'destination']) }}" class="tab {{ $filter === 'destination' ? 'active' : '' }}">Destinations</a>
                <a href="{{ route('catalog', ['type' => 'rental']) }}" class="tab {{ $filter === 'rental' ? 'active' : '' }}">Rental Armada</a>
            </div>
        </div>

        <div class="cards">
            @forelse($packages as $package)
                <article class="card">
                    @php
                        $isRental = str_contains(strtolower($package->category?->name ?? ''), 'rental');
                        $destinationPhotos = [
                            'https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=800&q=80',
                            'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80',
                            'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=800&q=80',
                            'https://images.unsplash.com/photo-1512100356356-de1b84283e18?auto=format&fit=crop&w=800&q=80',
                            'https://images.unsplash.com/photo-1439066615861-d1af74d74000?auto=format&fit=crop&w=800&q=80',
                        ];
                        $rentalPhotos = [
                            'https://images.unsplash.com/photo-1549317661-bd82c8ce0729?auto=format&fit=crop&w=800&q=80',
                            'https://images.unsplash.com/photo-1570125909232-eb263c188f7e?auto=format&fit=crop&w=800&q=80',
                            'https://images.unsplash.com/photo-1600661653561-629509216228?auto=format&fit=crop&w=800&q=80',
                        ];
                        $imgUrl = $package->image_path
                            ? (str_starts_with($package->image_path, 'uploads/') ? asset('../'.$package->image_path) : asset('storage/'.$package->image_path))
                            : ($isRental
                                ? $rentalPhotos[$package->id % count($rentalPhotos)]
                                : $destinationPhotos[$package->id % count($destinationPhotos)]);
                    @endphp
                    <img class="card-img" src="{{ $imgUrl }}" alt="{{ $package->name ?? $package->title }}">
                    <div class="card-body">
                        <div class="card-meta">
                            <span class="cat-chip">{{ $package->category?->name ?? 'Travel Package' }}</span>
                            <span>★ 4.9</span>
                        </div>
                        <h3 class="card-title">{{ $package->name ?? $package->title }}</h3>
                        <p class="card-desc">{{ \Illuminate\Support\Str::limit($package->description, 95) }}</p>
                        <div class="card-footer">
                            <div class="price-val">Rp {{ number_format((float) $package->price, 0, ',', '.') }}</div>
                            @auth
                                @if(auth()->user()->role === 'customer')
                                    <form method="POST" action="{{ route('packages.book', $package) }}" style="margin:0;">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <input type="hidden" name="travel_date" value="{{ now()->addDays(7)->toDateString() }}">
                                        <button type="submit" class="btn-primary">Beli / Sewa</button>
                                    </form>
                                @else
                                    <a href="{{ route('packages.edit', $package) }}" class="btn-primary">Edit</a>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn-primary">Login untuk Pesan</a>
                            @endauth
                        </div>
                    </div>
                </article>
            @empty
                <p style="color:#64748b;">Belum ada paket tersedia.</p>
            @endforelse
        </div>
    </main>
</body>
</html>
