<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(): View
    {
        $bookings = Booking::with('package.category')
            ->where('user_id', Auth::id())
            ->latest('id')
            ->get();

        return view('bookings.index', compact('bookings'));
    }

    /**
     * Halaman checkout: customer melihat ringkasan pesanan sebelum membayar.
     */
    public function checkout(Request $request, Package $package): View
    {
        $quantity = max(1, (int) $request->input('quantity', 1));
        $travelDate = $request->input('travel_date', now()->addDays(7)->toDateString());

        return view('bookings.checkout', compact('package', 'quantity', 'travelDate'));
    }

    /**
     * Simpan pesanan (status pending) lalu arahkan ke halaman pembayaran.
     */
    public function store(Request $request, Package $package): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'travel_date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'package_id' => $package->id,
            'travel_date' => $validated['travel_date'],
            'quantity' => $validated['quantity'],
            'total_price' => (float) $package->price * $validated['quantity'],
            'status' => 'pending',
            'payment_status' => 'pending',
        ]);

        return redirect()->route('bookings.pay', $booking);
    }

    /**
     * Halaman pembayaran: informasi rekening + form upload bukti TF.
     */
    public function pay(Booking $booking): View
    {
        abort_unless($booking->user_id === Auth::id(), 403);
        abort_if(in_array($booking->payment_status, ['paid', 'awaiting_confirmation']), 403, 'Bukti transfer sudah dikirim.');

        return view('bookings.pay', ['booking' => $booking->load('package.category')]);
    }

    /**
     * Customer mengunggah bukti transfer -> status jadi awaiting_confirmation.
     */
    public function uploadProof(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === Auth::id(), 403);

        if ($booking->payment_status === 'paid') {
            return redirect()->route('my-bookings.index')->with('error', 'Pembayaran ini sudah dikonfirmasi.');
        }

        $validated = $request->validate([
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'payment_method' => ['required', 'in:bank_transfer,qris,ewallet'],
        ]);

        // Hapus bukti lama jika pernah ditolak dan diunggah ulang.
        if ($booking->payment_proof) {
            Storage::disk('public')->delete($booking->payment_proof);
        }

        $booking->update([
            'payment_proof' => $request->file('payment_proof')->store('payments', 'public'),
            'payment_method' => $validated['payment_method'],
            'payment_status' => 'awaiting_confirmation',
        ]);

        return redirect()->route('my-bookings.index')->with('success', 'Bukti transfer berhasil dikirim. Menunggu konfirmasi admin.');
    }

    /**
     * Owner/admin mengonfirmasi pembayaran -> booking jadi paid.
     */
    public function confirm(Booking $booking): RedirectResponse
    {
        if (!$booking->payment_proof || $booking->payment_status === 'paid') {
            return back()->with('error', 'Booking ini belum mengunggah bukti transfer.');
        }

        $booking->update([
            'payment_status' => 'paid',
            'status' => 'paid',
            'paid_at' => now(),
            'confirmed_by' => Auth::id(),
            'confirmed_at' => now(),
        ]);

        return back()->with('success', "Pembayaran #TRV-{$booking->id} berhasil dikonfirmasi.");
    }

    /**
     * Owner/admin menolak bukti transfer -> customer bisa unggah ulang.
     */
    public function reject(Request $request, Booking $booking): RedirectResponse
    {
        if ($booking->payment_status !== 'awaiting_confirmation') {
            return back()->with('error', 'Booking ini tidak sedang menunggu konfirmasi.');
        }

        $request->validate(['reason' => ['required', 'string', 'max:255']]);

        $booking->update([
            'payment_status' => 'rejected',
            'status' => 'pending',
        ]);

        return back()->with('success', "Bukti transfer #TRV-{$booking->id} ditolak: " . $request->input('reason'));
    }
}
