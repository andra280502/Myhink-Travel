<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogPostController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PackageController;
use App\Models\Booking;
use App\Models\Package;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $allPackages = Package::with('category')->latest('id')->get();
    $rentals = $allPackages->filter(fn ($p) => str_contains(strtolower($p->category?->name ?? ''), 'rental'))->take(6);
    $destinations = $allPackages->reject(fn ($p) => str_contains(strtolower($p->category?->name ?? ''), 'rental'))->take(6);
    $packages = $destinations;
    return view('home', compact('destinations', 'rentals', 'packages'));
});

Route::get('/katalog', function (\Illuminate\Http\Request $request) {
    $filter = $request->query('type', 'all');
    $packages = Package::with('category')->latest('id')->get();
    if ($filter === 'rental') {
        $packages = $packages->filter(fn ($p) => str_contains(strtolower($p->category?->name ?? ''), 'rental'));
    } elseif ($filter === 'destination') {
        $packages = $packages->reject(fn ($p) => str_contains(strtolower($p->category?->name ?? ''), 'rental'));
    }
    return view('catalog', compact('packages', 'filter'));
})->name('catalog');

Route::view('/about', 'about')->name('about');
Route::get('/blog', [BlogPostController::class, 'publicIndex'])->name('blog.index');
Route::get('/info/{slug}', function (string $slug) {
    $pages = [
        'careers' => ['title' => 'Careers', 'subtitle' => 'Bergabunglah bersama tim Myhink Travel.', 'heading' => 'Peluang Karir', 'body' => 'Kami membuka kesempatan bagi Tour Leader, Operations Specialist, dan Customer Support yang bersemangat di bidang pariwisata.'],
        'tour-guides' => [
            'title' => 'Tour Guides',
            'subtitle' => 'Pemandu wisata berpengalaman dan bersertifikat.',
            'heading' => 'Layanan Pemandu Wisata',
            'body' => 'Setiap perjalanan bersama Myhink Travel didampingi oleh pemandu lokal profesional yang menguasai rute, budaya, dan keselamatan wisata.',
            'extra' => 'tour-guides',
        ],
        'travel-blog' => ['title' => 'Travel Blog', 'subtitle' => 'Inspirasi destinasi dan tips perjalanan terbaru.', 'heading' => 'Cerita & Panduan Wisata', 'body' => 'Temukan rekomendasi waktu terbaik berkunjung, perlengkapan wajib, dan destinasi tersembunyi di seluruh Indonesia.'],
        'privacy-policy' => ['title' => 'Privacy Policy', 'subtitle' => 'Kebijakan privasi data pengguna Myhink Travel.', 'heading' => 'Perlindungan Data Pribadi', 'body' => 'Data akun dan pemesanan Anda disimpan secara aman dan hanya digunakan untuk keperluan transaksi serta layanan perjalanan.'],
        'terms-of-service' => ['title' => 'Terms of Service', 'subtitle' => 'Syarat dan ketentuan layanan Myhink Travel.', 'heading' => 'Ketentuan Pemesanan', 'body' => 'Pemesanan paket wisata dan rental armada berlaku sesuai jadwal keberangkatan yang dipilih serta ketentuan pembatalan yang berlaku.'],
        'cookies' => ['title' => 'Cookies Policy', 'subtitle' => 'Penggunaan cookies pada situs Myhink Travel.', 'heading' => 'Penggunaan Cookies', 'body' => 'Kami menggunakan cookies sesi untuk menjaga status login dan meningkatkan kenyamanan navigasi Anda di website ini.'],
    ];
    abort_unless(isset($pages[$slug]), 404);
    return view('info', ['page' => $pages[$slug]]);
})->name('info.show');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('role:owner,admin,support')->group(function () {
    Route::get('/dashboard', function () {
        $totalRevenue = Booking::where('payment_status', 'paid')->sum('total_price');
        $totalBookings = Booking::count();
        $totalPackages = Package::count();
        $recentBookings = Booking::with(['user', 'package'])->latest('id')->take(7)->get();
        $pendingPayments = Booking::with(['user', 'package'])->where('payment_status', 'awaiting_confirmation')->latest('id')->get();
        $packages = Package::with('category')->latest('id')->take(5)->get();
        return view('admin.dashboard', compact('totalRevenue', 'totalBookings', 'totalPackages', 'recentBookings', 'packages', 'pendingPayments'));
    })->name('admin.dashboard');
    Route::get('packages/pdf', [PackageController::class, 'exportPdf'])->name('packages.pdf');
    Route::resource('packages', PackageController::class)->except('show');
    Route::get('/admin/blog', [BlogPostController::class, 'index'])->name('admin.blog.index');
    Route::post('/admin/blog', [BlogPostController::class, 'store'])->name('admin.blog.store');
    Route::delete('/admin/blog/{blogPost}', [BlogPostController::class, 'destroy'])->name('admin.blog.destroy');

    Route::middleware('role:owner,admin')->group(function () {
        Route::resource('categories', CategoryController::class);
    });

    Route::get('/support/dashboard', function () {
        $recentBookings = Booking::with(['user', 'package'])->latest('id')->take(10)->get();
        $pendingPayments = Booking::with(['user', 'package'])->where('payment_status', 'awaiting_confirmation')->latest('id')->get();
        $totalBookings = Booking::count();
        return view('support.dashboard', compact('recentBookings', 'totalBookings', 'pendingPayments'));
    })->middleware('role:owner,admin,support')->name('support.dashboard');
});

Route::middleware('role:customer')->group(function () {
    Route::get('/my-bookings', [BookingController::class, 'index'])->name('my-bookings.index');
    Route::get('/packages/{package}/checkout', [BookingController::class, 'checkout'])->name('packages.checkout');
    Route::post('/packages/{package}/book', [BookingController::class, 'store'])->name('packages.book');
    Route::get('/bookings/{booking}/pay', [BookingController::class, 'pay'])->name('bookings.pay');
    Route::post('/bookings/{booking}/proof', [BookingController::class, 'uploadProof'])->name('bookings.proof');
});

Route::middleware('role:owner,admin')->group(function () {
    Route::post('/bookings/{booking}/confirm', [BookingController::class, 'confirm'])->name('bookings.confirm');
    Route::post('/bookings/{booking}/reject', [BookingController::class, 'reject'])->name('bookings.reject');
});
