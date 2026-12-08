<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Paket Wisata Saya - Myhink Travel</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f8fafc; color: #0f172a; min-height: 100vh; }
        a { text-decoration: none; color: inherit; }

        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 16px 6%; background: #fff; border-bottom: 1px solid #e2e8f0; }
        .brand { display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 18px; }
        .brand-icon { width: 32px; height: 32px; border-radius: 8px; background: #0ea5e9; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; }
        .nav-right { display: flex; align-items: center; gap: 12px; font-size: 13px; }
        .btn-outline { padding: 8px 14px; border: 1px solid #cbd5e1; border-radius: 8px; background: #fff; font-weight: 600; color: #0f172a; }
        .btn-logout { padding: 8px 14px; border: 0; border-radius: 8px; background: #fee2e2; color: #dc2626; font-weight: 600; cursor: pointer; }

        .container { max-width: 1100px; margin: 36px auto; padding: 0 20px; }
        .hero-bar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 24px; }
        .hero-bar h1 { font-size: 26px; font-weight: 800; }
        .hero-bar p { color: #64748b; font-size: 14px; margin-top: 4px; }
        .btn-primary { padding: 10px 18px; border-radius: 10px; background: #0ea5e9; color: #fff; font-size: 14px; font-weight: 600; display: inline-block; }
        .btn-primary:hover { background: #0284c7; }

        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .stat { background: #fff; padding: 18px 20px; border-radius: 14px; border: 1px solid #e2e8f0; }
        .stat span { font-size: 12px; color: #64748b; display: block; margin-bottom: 6px; }
        .stat strong { font-size: 22px; font-weight: 800; }

        .panel { background: #fff; border-radius: 16px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04); }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { text-align: left; padding: 14px 18px; background: #f8fafc; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1px solid #e2e8f0; white-space: nowrap; }
        td { padding: 16px 18px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; white-space: nowrap; }
        .badge.paid { background: #dcfce7; color: #166534; }
        .badge.pending { background: #fef9c3; color: #854d0e; }
        .badge.awaiting_confirmation { background: #dbeafe; color: #1e40af; }
        .badge.rejected { background: #fee2e2; color: #991b1b; }
        .btn-pay { display: inline-block; padding: 7px 14px; border-radius: 8px; background: #f59e0b; color: #fff; font-size: 12px; font-weight: 700; white-space: nowrap; }
        .btn-pay:hover { background: #d97706; }
        .btn-proof { color: #0ea5e9; font-size: 12px; font-weight: 700; }
        .flash { padding: 12px 16px; background: #dcfce7; color: #166534; border-radius: 10px; margin-bottom: 18px; font-size: 14px; }
        .empty { text-align: center; padding: 48px 20px; color: #64748b; }
        .empty h3 { color: #0f172a; margin-bottom: 6px; font-size: 18px; }
        .empty p { font-size: 14px; margin-bottom: 18px; }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ url('/') }}" class="brand">
            <span class="brand-icon">M</span>
            <span>Myhink Travel</span>
        </a>
        <div class="nav-right">
            <span style="color:#64748b;">{{ auth()->user()->name }}</span>
            <a href="{{ url('/') }}" class="btn-outline">Beranda</a>
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <main class="container">
        <div class="hero-bar">
            <div>
                <h1>Paket Wisata Saya</h1>
                <p>Kelola dan pantau semua perjalanan yang telah Anda pesan.</p>
            </div>
            <a href="{{ url('/katalog') }}" class="btn-primary">+ Jelajahi Paket</a>
        </div>

        @if(session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif

        <div class="stats">
            <div class="stat"><span>Total Pesanan</span><strong>{{ $bookings->count() }}</strong></div>
            <div class="stat"><span>Sudah Dibayar</span><strong>{{ $bookings->where('payment_status', 'paid')->count() }}</strong></div>
            <div class="stat"><span>Total Pengeluaran</span><strong>Rp {{ number_format((float) $bookings->where('payment_status', 'paid')->sum('total_price'), 0, ',', '.') }}</strong></div>
            <div class="stat"><span>Status Akun</span><strong style="color:#0ea5e9;">Customer</strong></div>
        </div>

        <div class="panel">
            @if($bookings->isEmpty())
                <div class="empty">
                    <h3>Belum ada paket yang dibeli</h3>
                    <p>Mulai rencanakan liburan Anda dan pilih paket wisata terbaik dari Myhink Travel.</p>
                    <a href="{{ url('/katalog') }}" class="btn-primary">Lihat Paket Wisata</a>
                </div>
            @else
                <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Paket</th>
                            <th>Kategori</th>
                            <th>Tanggal Berangkat</th>
                            <th>Jumlah</th>
                            <th>Total Harga</th>
                            <th>Pembayaran</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $index => $booking)
                            @php($badge = match($booking->payment_status) {
                                'paid' => ['Sudah Dibayar', 'paid'],
                                'awaiting_confirmation' => ['Menunggu Konfirmasi', 'awaiting_confirmation'],
                                'rejected' => ['Ditolak', 'rejected'],
                                default => ['Belum Bayar', 'pending'],
                            })
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $booking->package?->name ?? $booking->package?->title ?? '-' }}</strong></td>
                                <td>{{ $booking->package?->category?->name ?? '-' }}</td>
                                <td>{{ $booking->travel_date?->format('d M Y') ?? '-' }}</td>
                                <td>{{ $booking->quantity }}</td>
                                <td><strong>Rp {{ number_format((float) $booking->total_price, 0, ',', '.') }}</strong></td>
                                <td><span class="badge {{ $badge[1] }}">{{ $badge[0] }}</span></td>
                                <td><span class="badge {{ $booking->payment_status === 'paid' ? 'paid' : 'pending' }}">{{ strtoupper($booking->status) }}</span></td>
                                <td>
                                    @if(in_array($booking->payment_status, ['pending', 'rejected']))
                                        <a href="{{ route('bookings.pay', $booking) }}" class="btn-pay">{{ $booking->payment_status === 'rejected' ? 'Unggah Ulang' : 'Bayar Sekarang' }}</a>
                                    @elseif($booking->payment_proof)
                                        <a href="{{ asset('storage/'.$booking->payment_proof) }}" target="_blank" class="btn-proof">Lihat Bukti TF</a>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            @endif
        </div>
    </main>
</body>
</html>
