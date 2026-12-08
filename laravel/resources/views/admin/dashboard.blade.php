<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - Myhink Travel</title>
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
        .search { width: 320px; padding: 9px 14px; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc; font-size: 13px; }
        .user-info { display: flex; align-items: center; gap: 12px; font-size: 13px; }
        .avatar { width: 34px; height: 34px; border-radius: 50%; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-weight: 700; }
        .btn-logout { padding: 7px 12px; border: 1px solid #e2e8f0; border-radius: 8px; background: #fff; cursor: pointer; font-size: 12px; font-weight: 600; color: #dc2626; }

        .content { padding: 28px; max-width: 1200px; width: 100%; margin: 0 auto; }
        .page-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px; }
        .page-head h1 { font-size: 24px; font-weight: 800; }
        .page-head p { font-size: 13px; color: #64748b; margin-top: 2px; }
        .btn-primary { padding: 10px 18px; border-radius: 10px; background: #0ea5e9; color: #fff; font-size: 14px; font-weight: 600; }

        /* KPI */
        .kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px; margin-bottom: 24px; }
        .kpi { background: #fff; padding: 20px; border-radius: 14px; border: 1px solid #e2e8f0; }
        .kpi-top { display: flex; justify-content: space-between; align-items: center; font-size: 13px; color: #64748b; margin-bottom: 12px; }
        .kpi-pill { font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 999px; background: #dcfce7; color: #166534; }
        .kpi-val { font-size: 26px; font-weight: 800; }
        .kpi-sub { font-size: 12px; color: #94a3b8; margin-top: 4px; }

        /* Grid */
        .grid { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; }
        .panel { background: #fff; border-radius: 14px; border: 1px solid #e2e8f0; padding: 20px; }
        .panel-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .panel-head h2 { font-size: 16px; font-weight: 700; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th { text-align: left; color: #94a3b8; font-size: 11px; text-transform: uppercase; padding: 10px 8px; border-bottom: 1px solid #f1f5f9; }
        td { padding: 12px 8px; border-bottom: 1px solid #f1f5f9; }
        .status { padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 600; background: #dcfce7; color: #166534; }
        .pkg-item { display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid #f1f5f9; font-size: 13px; }
        .pkg-item:last-child { border-bottom: 0; }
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
            <a href="{{ route('admin.dashboard') }}" class="nav-item active"><span>Dashboard</span></a>
            <a href="{{ route('packages.index') }}" class="nav-item"><span>Tour Packages</span><span class="nav-badge">{{ $totalPackages }}</span></a>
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
            <input class="search" type="text" placeholder="Search bookings, guests or IDs...">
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
                    <h1>Travel operations</h1>
                    <p>{{ now()->translatedFormat('l, d F Y') }} &middot; Ringkasan operasional Myhink Travel.</p>
                </div>
                <a href="{{ route('packages.create') }}" class="btn-primary">+ Tambah Paket</a>
            </div>

            <section class="kpis">
                <div class="kpi">
                    <div class="kpi-top"><span>Total Revenue</span><span class="kpi-pill">Paid</span></div>
                    <div class="kpi-val">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                    <div class="kpi-sub">Total pendapatan transaksi terkonfirmasi</div>
                </div>
                <div class="kpi">
                    <div class="kpi-top"><span>Menunggu Konfirmasi</span><span class="kpi-pill" style="background:#fef9c3; color:#854d0e;">Action</span></div>
                    <div class="kpi-val">{{ $pendingPayments->count() }}</div>
                    <div class="kpi-sub">Bukti transfer perlu diverifikasi</div>
                </div>
                <div class="kpi">
                    <div class="kpi-top"><span>Active Bookings</span><span class="kpi-pill">Orders</span></div>
                    <div class="kpi-val">{{ $totalBookings }}</div>
                    <div class="kpi-sub">Total pemesanan paket</div>
                </div>
                <div class="kpi">
                    <div class="kpi-top"><span>Tour Packages</span><span class="kpi-pill">Active</span></div>
                    <div class="kpi-val">{{ $totalPackages }}</div>
                    <div class="kpi-sub">Paket wisata tersedia</div>
                </div>
            </section>

            @if($pendingPayments->isNotEmpty())
                <section class="panel" style="margin-bottom: 24px;">
                    <div class="panel-head">
                        <h2>&#128179; Konfirmasi Pembayaran</h2>
                        <span style="font-size:12px; color:#854d0e; font-weight:700;">{{ $pendingPayments->count() }} bukti transfer menunggu verifikasi</span>
                    </div>
                    <table>
                        <thead>
                            <tr><th>ID</th><th>Customer</th><th>Paket</th><th>Total</th><th>Bukti</th><th style="width:170px;">Aksi</th></tr>
                        </thead>
                        <tbody>
                            @foreach($pendingPayments as $booking)
                                <tr>
                                    <td>#TRV-{{ $booking->id }}</td>
                                    <td><strong>{{ $booking->user?->name ?? 'Guest' }}</strong></td>
                                    <td>{{ $booking->package?->name ?? '-' }}</td>
                                    <td><strong>Rp {{ number_format((float) $booking->total_price, 0, ',', '.') }}</strong></td>
                                    <td><a href="{{ asset('storage/'.$booking->payment_proof) }}" target="_blank" style="color:#0ea5e9; font-weight:700; font-size:12px;">Lihat Bukti &rarr;</a></td>
                                    <td>
                                        <form method="POST" action="{{ route('bookings.confirm', $booking) }}" style="display:inline; margin:0;">
                                            @csrf
                                            <button type="submit" style="padding:6px 12px; border:0; border-radius:8px; background:#16a34a; color:#fff; font-size:12px; font-weight:700; cursor:pointer;">Konfirmasi</button>
                                        </form>
                                        <form method="POST" action="{{ route('bookings.reject', $booking) }}" style="display:inline; margin:6px 0 0;" onsubmit="var r = prompt('Alasan penolakan:'); if(!r) return false; this.querySelector('[name=reason]').value = r;">
                                            @csrf
                                            <input type="hidden" name="reason" value="">
                                            <button type="submit" style="padding:6px 12px; border:1px solid #fecaca; border-radius:8px; background:#fff; color:#dc2626; font-size:12px; font-weight:700; cursor:pointer;">Tolak</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </section>
            @endif

            <section class="grid">
                <div class="panel">
                    <div class="panel-head">
                        <h2>Recent Transactions</h2>
                        <a href="{{ route('packages.pdf') }}" target="_blank" style="font-size:12px; color:#0ea5e9; font-weight:600;">Export PDF &rarr;</a>
                    </div>
                    <table>
                        <thead>
                            <tr><th>ID</th><th>Customer</th><th>Paket</th><th>Total</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @forelse($recentBookings as $booking)
                                <tr>
                                    <td>#TRV-{{ $booking->id }}</td>
                                    <td><strong>{{ $booking->user?->name ?? 'Guest' }}</strong></td>
                                    <td>{{ $booking->package?->name ?? $booking->package?->title ?? '-' }}</td>
                                    <td>Rp {{ number_format((float) $booking->total_price, 0, ',', '.') }}</td>
                                    <td><span class="status">{{ ucfirst($booking->status) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" style="text-align:center; color:#64748b;">Belum ada transaksi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="panel">
                    <div class="panel-head">
                        <h2>Tour Packages</h2>
                        <a href="{{ route('packages.index') }}" style="font-size:12px; color:#0ea5e9; font-weight:600;">Kelola &rarr;</a>
                    </div>
                    @forelse($packages as $pkg)
                        <div class="pkg-item">
                            <div>
                                <strong style="display:block;">{{ $pkg->name ?? $pkg->title }}</strong>
                                <span style="font-size:11px; color:#64748b;">{{ $pkg->category?->name ?? 'Paket Wisata' }}</span>
                            </div>
                            <strong style="color:#0ea5e9;">Rp {{ number_format((float) $pkg->price, 0, ',', '.') }}</strong>
                        </div>
                    @empty
                        <p style="font-size:13px; color:#64748b;">Belum ada paket wisata.</p>
                    @endforelse
                </div>
            </section>
        </main>
    </div>
</body>
</html>
