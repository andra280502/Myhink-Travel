<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Package;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_full_payment_flow(): void
    {
        $this->seed(\Database\Seeders\RoleAndCatalogSeeder::class);

        $customer = User::factory()->create(['role' => 'customer']);
        $package = Package::first();
        $admin = User::where('role', 'admin')->first();

        // 1. Checkout view
        $this->actingAs($customer)
            ->get(route('packages.checkout', ['package' => $package, 'quantity' => 2]))
            ->assertOk();

        // 2. Store booking -> diarahkan ke halaman bayar
        $response = $this->actingAs($customer)->post(route('packages.book', $package), [
            'quantity' => 2,
            'travel_date' => now()->addDays(7)->toDateString(),
        ]);
        $booking = Booking::latest('id')->first();
        $this->assertEquals('pending', $booking->payment_status);
        $response->assertRedirect(route('bookings.pay', $booking));

        // 3. Pay page
        $this->get(route('bookings.pay', $booking))->assertOk();

        // 4. Upload bukti TF
        $this->actingAs($customer)
            ->post(route('bookings.proof', $booking), [
                'payment_method' => 'bank_transfer',
                'payment_proof' => \Illuminate\Http\Testing\File::fake()->image('bukti.jpg'),
            ])
            ->assertRedirect(route('my-bookings.index'));
        $this->assertEquals('awaiting_confirmation', $booking->fresh()->payment_status);

        // 5. Admin konfirmasi
        $confirm = $this->actingAs($admin, 'web')->post(route('bookings.confirm', $booking));
        $confirm->assertRedirect();
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'payment_status' => 'paid']);
        $fresh = $booking->fresh();
        $this->assertEquals('paid', $fresh->payment_status);
        $this->assertEquals('paid', $fresh->status);
        $this->assertEquals($admin->id, $fresh->confirmed_by);

        // 6. Dashboard admin memuat panel konfirmasi
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();

        // 7. Customer tidak bisa mengakses halaman bayar ulang
        $this->actingAs($customer)->get(route('bookings.pay', $booking))->assertForbidden();
    }
}
