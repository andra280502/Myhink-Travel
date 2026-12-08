<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pembayaran - Myhink Travel</title>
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
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; align-items: start; }
        .panel { background: #fff; border-radius: 16px; border: 1px solid #e2e8f0; padding: 26px; box-shadow: 0 4px 20px rgba(15,23,42,.04); }
        .panel h2 { font-size: 17px; font-weight: 700; margin-bottom: 16px; }
        .summary-row { display: flex; justify-content: space-between; font-size: 14px; padding: 10px 0; border-bottom: 1px solid #f1f5f9; }
        .summary-row.total { border-bottom: 0; font-size: 18px; font-weight: 800; color: #0284c7; }
        .bank-item { display: flex; gap: 12px; align-items: center; padding: 12px 14px; border: 1px solid #e2e8f0; border-radius: 12px; margin-bottom: 10px; background: #f8fafc; }
        .bank-item b { display: block; font-size: 14px; }
        .bank-item span { font-size: 13px; color: #64748b; }
        .bank-icon { width: 38px; height: 38px; border-radius: 10px; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-weight: 800; flex: none; }
        label { display: block; font-size: 13px; font-weight: 600; margin: 16px 0 6px; }
        select { width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 14px; font-family: inherit; background: #f8fafc; }
        .dropzone { margin-top: 8px; border: 2px dashed #cbd5e1; border-radius: 12px; padding: 28px; text-align: center; color: #64748b; font-size: 13px; cursor: pointer; transition: border-color .2s; }
        .dropzone:hover { border-color: #0ea5e9; }
        .dropzone input { display: none; }
        .btn-primary { width: 100%; margin-top: 18px; padding: 12px; border: 0; border-radius: 10px; background: #0ea5e9; color: #fff; font-size: 15px; font-weight: 700; cursor: pointer; }
        .btn-primary:hover { background: #0284c7; }
        .note { font-size: 12px; color: #94a3b8; margin-top: 10px; }
        .error { color: #dc2626; font-size: 12px; margin-top: 6px; }
        .alert { padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; font-size: 14px; font-weight: 600; }
        .alert.error { background: #fee2e2; color: #991b1b; }
        .rejected-box { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 14px 18px; border-radius: 12px; font-size: 13px; font-weight: 600; margin-bottom: 16px; }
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
        <h1>Pembayaran</h1>
        <p class="sub">Selesaikan pembayaran pesanan #TRV-{{ $booking->id }} lalu unggah bukti transfer.</p>

        @if(session('error'))<div class="alert error">{{ session('error') }}</div>@endif
        @if($booking->payment_status === 'rejected')
            <div class="rejected-box">&#9888;&#65039; Bukti transfer sebelumnya ditolak oleh admin. Silakan unggah ulang bukti transfer yang benar.</div>
        @endif

        <div class="grid">
            <div class="panel">
                <h2>Transfer ke Rekening Berikut</h2>
                <div class="bank-item"><div class="bank-icon">BC</div><div><b>BCA &mdash; 1234567890</b><span>a.n. Myhink Travel Indonesia</span></div></div>
                <div class="bank-item"><div class="bank-icon">BR</div><div><b>BRI &mdash; 0987654321123</b><span>a.n. Myhink Travel Indonesia</span></div></div>
                <div class="bank-item"><div class="bank-icon">MD</div><div><b>Mandiri &mdash; 1122334455</b><span>a.n. Myhink Travel Indonesia</span></div></div>
                <div class="bank-item"><div class="bank-icon">QR</div><div><b>QRIS Myhink Travel</b><span>Scan QRIS semua e-wallet &amp; mobile banking</span></div></div>

                <form method="POST" action="{{ route('bookings.proof', $booking) }}" enctype="multipart/form-data">
                    @csrf
                    <label for="payment_method">Metode Pembayaran</label>
                    <select id="payment_method" name="payment_method" required>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="qris">QRIS</option>
                        <option value="ewallet">E-Wallet (OVO/DANA/GoPay)</option>
                    </select>

                    <label>Bukti Transfer</label>
                    <label class="dropzone" for="payment_proof">
                        &#128247; Klik untuk memilih foto bukti transfer<br>
                        <small style="color:#94a3b8;">Format JPG/PNG/WEBP, maksimal 5 MB</small>
                        <input type="file" id="payment_proof" name="payment_proof" accept="image/jpeg,image/png,image/webp" onchange="document.getElementById('file-name').textContent = this.files[0] ? this.files[0].name : '';" required>
                        <div id="file-name" style="margin-top:8px; color:#0284c7; font-weight:700;"></div>
                    </label>
                    @error('payment_proof')<div class="error">{{ $message }}</div>@enderror

                    <button type="submit" class="btn-primary">Kirim Bukti Transfer</button>
                    <p class="note">Pesanan akan dikonfirmasi oleh admin setelah bukti transfer diverifikasi.</p>
                </form>
            </div>

            <div class="panel">
                <h2>Ringkasan Pesanan</h2>
                <div class="summary-row"><span>No. Pesanan</span><strong>#TRV-{{ $booking->id }}</strong></div>
                <div class="summary-row"><span>Paket</span><strong>{{ $booking->package?->name }}</strong></div>
                <div class="summary-row"><span>Kategori</span><span>{{ $booking->package?->category?->name ?? '-' }}</span></div>
                <div class="summary-row"><span>Tanggal Berangkat</span><span>{{ $booking->travel_date?->format('d M Y') ?? '-' }}</span></div>
                <div class="summary-row"><span>Jumlah</span><span>{{ $booking->quantity }} orang</span></div>
                <div class="summary-row total"><span>Total Bayar</span><span>Rp {{ number_format((float)$booking->total_price, 0, ',', '.') }}</span></div>
                <a href="{{ route('my-bookings.index') }}" class="back">&larr; Kembali ke daftar pesanan</a>
            </div>
        </div>
    </main>
</body>
</html>
