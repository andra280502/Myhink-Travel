<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout - Myhink Travel</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f8fafc; color: #0f172a; min-height: 100vh; }
        a { text-decoration: none; color: inherit; }
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 16px 6%; background: #fff; border-bottom: 1px solid #e2e8f0; }
        .brand { display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 18px; }
        .brand-icon { width: 32px; height: 32px; border-radius: 8px; background: #0ea5e9; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; }
        .container { max-width: 860px; margin: 40px auto; padding: 0 20px; }
        h1 { font-size: 26px; font-weight: 800; margin-bottom: 6px; }
        .sub { color: #64748b; font-size: 14px; margin-bottom: 24px; }
        .grid { display: grid; grid-template-columns: 1.2fr 1fr; gap: 20px; align-items: start; }
        .panel { background: #fff; border-radius: 16px; border: 1px solid #e2e8f0; padding: 26px; box-shadow: 0 4px 20px rgba(15,23,42,.04); }
        .panel h2 { font-size: 17px; font-weight: 700; margin-bottom: 16px; }
        label { display: block; font-size: 13px; font-weight: 600; margin: 14px 0 6px; }
        input, select { width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 14px; font-family: inherit; background: #f8fafc; }
        .summary-row { display: flex; justify-content: space-between; font-size: 14px; padding: 10px 0; border-bottom: 1px solid #f1f5f9; }
        .summary-row.total { border-bottom: 0; font-size: 17px; font-weight: 800; color: #0284c7; margin-top: 6px; }
        .pkg-photo { height: 130px; border-radius: 12px; background: linear-gradient(135deg, #0ea5e9, #0f766e); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 30px; font-weight: 800; overflow: hidden; margin-bottom: 16px; }
        .pkg-photo img { width: 100%; height: 100%; object-fit: cover; }
        .btn-primary { width: 100%; margin-top: 20px; padding: 12px; border: 0; border-radius: 10px; background: #0ea5e9; color: #fff; font-size: 15px; font-weight: 700; cursor: pointer; }
        .btn-primary:hover { background: #0284c7; }
        .note { font-size: 12px; color: #94a3b8; margin-top: 12px; text-align: center; }
        .error { color: #dc2626; font-size: 12px; margin-top: 4px; }
        .back { display: inline-block; margin-top: 18px; color: #0ea5e9; font-weight: 600; font-size: 13px; }
        @media (max-width: 760px) { .grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ url('/') }}" class="brand"><span class="brand-icon">M</span><span>Myhink Travel</span></a>
        <a href="{{ route('my-bookings.index') }}" class="btn-outline" style="padding:8px 16px; border:1px solid #cbd5e1; border-radius:999px; font-size:13px; font-weight:600;">Paket Saya</a>
    </nav>

    <main class="container">
        <h1>Checkout</h1>
        <p class="sub">Periksa pesanan Anda sebelum melanjutkan ke pembayaran.</p>

        <div class="grid">
            <div class="panel">
                <h2>Detail Pesanan</h2>
                <div class="pkg-photo">
                    @if($package->image_path)
                        <img src="{{ asset('storage/'.$package->image_path) }}" alt="{{ $package->name }}">
                    @else
                        {{ strtoupper(substr($package->name, 0, 2)) }}
                    @endif
                </div>
                <form method="POST" action="{{ route('packages.book', $package) }}">
                    @csrf
                    <label for="travel_date">Tanggal Berangkat</label>
                    <input type="date" id="travel_date" name="travel_date" value="{{ old('travel_date', $travelDate) }}" min="{{ now()->toDateString() }}" required>
                    @error('travel_date')<div class="error">{{ $message }}</div>@enderror

                    <label for="quantity">Jumlah Orang</label>
                    <input type="number" id="quantity" name="quantity" value="{{ old('quantity', $quantity) }}" min="1" max="{{ $package->quota ?? 100 }}" required>
                    @error('quantity')<div class="error">{{ $message }}</div>@enderror

                    <button type="submit" class="btn-primary">Buat Pesanan &amp; Bayar</button>
                    <p class="note">Setelah pesanan dibuat, Anda akan diarahkan ke halaman pembayaran untuk mengunggah bukti transfer.</p>
                </form>
            </div>

            <div class="panel">
                <h2>Ringkasan</h2>
                <div class="summary-row"><span>Paket</span><strong>{{ $package->name }}</strong></div>
                <div class="summary-row"><span>Kategori</span><span>{{ $package->category?->name ?? '-' }}</span></div>
                <div class="summary-row"><span>Destinasi</span><span>{{ $package->destination ?? '-' }}</span></div>
                <div class="summary-row"><span>Durasi</span><span>{{ $package->duration_days ?? 1 }} hari</span></div>
                <div class="summary-row"><span>Harga / orang</span><span>Rp {{ number_format((float)$package->price, 0, ',', '.') }}</span></div>
                <div class="summary-row total"><span>Total</span><span>Rp {{ number_format((float)$package->price * $quantity, 0, ',', '.') }}</span></div>
                <a href="{{ url('/katalog') }}" class="back">&larr; Kembali ke katalog</a>
            </div>
        </div>
    </main>
</body>
</html>
