<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Support - Myhink Travel</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f8fafc;
            color: #0f172a;
            display: flex;
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .sidebar {
            width: 240px;
            background: #fff;
            border-right: 1px solid #e2e8f0;
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 8px 24px;
        }

        .brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #0ea5e9;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        .brand-text strong {
            display: block;
            font-size: 15px;
        }

        .brand-text span {
            font-size: 10px;
            letter-spacing: 1px;
            color: #64748b;
            font-weight: 700;
        }

        .menu-label {
            font-size: 11px;
            font-weight: 700;
            color: #94a3b8;
            letter-spacing: 1px;
            padding: 0 12px 10px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            color: #475569;
            margin-bottom: 4px;
        }

        .nav-item:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        .nav-item.active {
            background: #e0f2fe;
            color: #0284c7;
            font-weight: 600;
        }

        .nav-badge {
            background: #0ea5e9;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 999px;
        }

        .promo-box {
            background: #0f172a;
            color: #fff;
            padding: 16px;
            border-radius: 12px;
            font-size: 12px;
        }

        .promo-box strong {
            display: block;
            margin-bottom: 4px;
            font-size: 13px;
        }

        .promo-box p {
            color: #94a3b8;
            line-height: 1.4;
        }

        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 14px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
        }

        .avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #e0f2fe;
            color: #0284c7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .btn-logout {
            padding: 7px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #fff;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            color: #dc2626;
        }

        .content {
            padding: 28px;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
        }

        .page-head h1 {
            font-size: 24px;
            font-weight: 800;
        }

        .page-head p {
            font-size: 13px;
            color: #64748b;
            margin-top: 2px;
        }

        .kpis {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-bottom: 24px;
            margin-top: 24px;
        }

        .kpi {
            background: #fff;
            padding: 20px;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
        }

        .kpi-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            color: #64748b;
            margin-bottom: 12px;
        }

        .kpi-pill {
            font-size: 11px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 999px;
            background: #dcfce7;
            color: #166534;
        }

        .kpi-val {
            font-size: 26px;
            font-weight: 800;
        }

        .kpi-sub {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 4px;
        }

        .panel {
            background: #fff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            padding: 20px;
        }

        .panel-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .panel-head h2 {
            font-size: 16px;
            font-weight: 700;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th {
            text-align: left;
            color: #94a3b8;
            font-size: 11px;
            text-transform: uppercase;
            padding: 10px 8px;
            border-bottom: 1px solid #f1f5f9;
        }

        td {
            padding: 12px 8px;
            border-bottom: 1px solid #f1f5f9;
        }

        .status {
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            background: #dcfce7;
            color: #166534;
        }

        @media (max-width: 900px) {
            .sidebar {
                display: none;
            }
        }
    </style>
</head>

<body>
    <aside class="sidebar">
        <div>
            <a href="{{ url('/') }}" class="brand">
                <div class="brand-icon">M</div>
                <div class="brand-text">
                    <strong>Myhink Travel</strong>
                    <span>CUSTOMER SUPPORT</span>
                </div>
            </a>
            <div class="menu-label">WORKSPACE</div>
            <a href="{{ route('support.dashboard') }}" class="nav-item active"><span>Dashboard</span></a>
            <a href="{{ route('admin.dashboard') }}" class="nav-item"><span>Operations</span></a>
            <a href="{{ url('/') }}" class="nav-item"><span>Lihat Website</span></a>
        </div>
        <div class="promo-box">
            <strong>Support Mode Active</strong>
            <p>Pantau transaksi dan bantu customer dengan cepat.</p>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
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
                <h1>Customer Support</h1>
                <p>{{ now()->translatedFormat('l, d F Y') }} &middot; Ringkasan transaksi terbaru untuk layanan
                    pelanggan.</p>
            </div>

            <section class="kpis">
                <div class="kpi">
                    <div class="kpi-top"><span>Total Bookings</span><span class="kpi-pill">Orders</span></div>
                    <div class="kpi-val">{{ $totalBookings }}</div>
                    <div class="kpi-sub">Total pemesanan pelanggan</div>
                </div>
            </section>

            <section class="panel">
                <div class="panel-head">
                    <h2>Recent Transactions</h2>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Paket</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentBookings as $booking)
                            <tr>
                                <td>#TRV-{{ $booking->id }}</td>
                                <td><strong>{{ $booking->user?->name ?? 'Guest' }}</strong></td>
                                <td>{{ $booking->package?->name ?? $booking->package?->title ?? '-' }}</td>
                                <td>{{ $booking->travel_date?->format('d M Y') ?? '-' }}</td>
                                <td>Rp {{ number_format((float) $booking->total_price, 0, ',', '.') }}</td>
                                <td><span class="status">{{ ucfirst($booking->status) }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center; color:#64748b;">Belum ada transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        </main>
    </div>
</body>

</html>
