<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\MuaProfile;
use App\Models\Payment;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TimezoneDeadlineAndConfigTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    private function makeMua(): User
    {
        $mua = User::factory()->create([
            'role' => 'mua',
            'email_verified_at' => now(),
        ]);

        MuaProfile::create([
            'user_id' => $mua->id,
            'studio_name' => 'Studio ' . $mua->name,
            'city' => 'Padang',
            'verification_status' => 'verified',
        ]);

        return $mua;
    }

    private function makeService(User $mua): Service
    {
        return Service::create([
            'user_id' => $mua->id,
            'title' => 'Makeup Wisuda',
            'category' => 'graduation',
            'price' => 200000,
            'duration_minutes' => 60,
            'description' => 'Paket rias wisuda',
        ]);
    }

    private function makeBooking(User $client, User $mua, Service $service, array $overrides = []): Booking
    {
        return Booking::create(array_merge([
            'client_id' => $client->id,
            'mua_id' => $mua->id,
            'service_id' => $service->id,
            'booking_date' => Carbon::now()->next(Carbon::MONDAY)->toDateString(),
            'booking_time' => '10:00',
            'location_address' => 'Jl. Contoh No. 1, Padang',
            'total_price' => $service->price,
            'status' => 'waiting_payment',
            'payment_status' => 'unpaid',
            'payment_deadline' => now()->addHours(2),
        ], $overrides));
    }

    public function test_application_timezone_uses_asia_jakarta(): void
    {
        $this->assertSame('Asia/Jakarta', config('app.timezone'));
        $this->assertSame('Asia/Jakarta', now()->timezoneName);
        $this->assertSame('WIB', now()->format('T'));
    }

    public function test_today_past_slots_are_unavailable_and_cannot_be_booked(): void
    {
        // Senin, 5 Januari 2026 pukul 10:15 WIB.
        Carbon::setTestNow(Carbon::parse('2026-01-05 10:15:00'));

        $mua = $this->makeMua();
        $service = $this->makeService($mua);
        $client = User::factory()->create(['role' => 'client']);
        $date = '2026-01-05';

        $slots = collect(
            $this->getJson(route('mua.availability', [
                'mua' => $mua,
                'date' => $date,
                'service_id' => $service->id,
            ]))
                ->assertOk()
                ->json('slots')
        )->keyBy('time');

        $this->assertFalse($slots['08:00']['available']);
        $this->assertSame('past', $slots['08:00']['reason']);
        $this->assertFalse($slots['10:00']['available']);
        $this->assertSame('past', $slots['10:00']['reason']);
        $this->assertTrue($slots['10:30']['available']);
        $this->assertNull($slots['10:30']['reason']);
        $this->assertTrue($slots['16:00']['available']);

        $this->actingAs($client)
            ->post(route('bookings.store'), [
                'mua_id' => $mua->id,
                'service_id' => $service->id,
                'booking_date' => $date,
                'booking_time' => '10:00',
                'location_address' => 'Jl. Contoh',
            ])
            ->assertSessionHasErrors('booking_time');

        $this->assertDatabaseCount('bookings', 0);

        $this->actingAs($client)
            ->post(route('bookings.store'), [
                'mua_id' => $mua->id,
                'service_id' => $service->id,
                'booking_date' => $date,
                'booking_time' => '10:30',
                'location_address' => 'Jl. Contoh',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_rejected_payment_gives_client_new_reupload_deadline(): void
    {
        Storage::fake();

        $client = User::factory()->create(['role' => 'client']);
        $admin = User::factory()->create(['role' => 'admin']);
        $mua = $this->makeMua();
        $service = $this->makeService($mua);
        $booking = $this->makeBooking($client, $mua, $service, [
            'payment_deadline' => now()->subHour(),
        ]);

        Storage::put('payment_proofs/bukti-salah.jpg', 'dummy');
        $payment = Payment::create([
            'booking_id' => $booking->id,
            'user_id' => $client->id,
            'type' => 'full',
            'amount' => 200000,
            'bank_name' => 'BCA',
            'sender_name' => 'Klien',
            'proof_image' => 'payment_proofs/bukti-salah.jpg',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.payments.reject', $payment), [
                'admin_notes' => 'Nominal tidak sesuai.',
            ])
            ->assertSessionHasNoErrors();

        $booking->refresh();
        $this->assertSame('waiting_payment', $booking->status);
        $this->assertSame('unpaid', $booking->payment_status);
        $this->assertTrue($booking->payment_deadline->isFuture());
        $this->assertTrue($booking->isPayable());
        $this->assertSame('rejected', $payment->fresh()->status);
        Storage::assertMissing('payment_proofs/bukti-salah.jpg');
    }

    public function test_dp_verification_sets_remaining_deadline_and_full_payment_clears_it(): void
    {
        Storage::fake();

        $client = User::factory()->create(['role' => 'client']);
        $admin = User::factory()->create(['role' => 'admin']);
        $mua = $this->makeMua();
        $service = $this->makeService($mua);
        $booking = $this->makeBooking($client, $mua, $service);

        $this->actingAs($client)
            ->post(route('payments.store', $booking), [
                'type' => 'dp',
                'amount' => 100000,
                'bank_name' => 'BCA',
                'sender_name' => 'Klien',
                'proof_image' => UploadedFile::fake()->create('bukti.jpg', 100, 'image/jpeg'),
            ])
            ->assertSessionHasNoErrors();

        $dp = Payment::where('type', 'dp')->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.payments.verify', $dp))
            ->assertSessionHasNoErrors();

        $booking->refresh();
        $this->assertSame('confirmed', $booking->status);
        $this->assertSame('dp_paid', $booking->payment_status);
        $this->assertNotNull($booking->payment_deadline);
        $this->assertTrue($booking->payment_deadline->isFuture());

        // Pelunasan tetap diterima walaupun deadline pelunasan sudah lewat.
        $booking->update(['payment_deadline' => now()->subHour()]);
        $this->assertTrue($booking->fresh()->isRemainingPaymentOverdue());
        $this->assertTrue($booking->fresh()->isPayable());

        $this->actingAs($client)
            ->get(route('bookings.show', $booking))
            ->assertOk()
            ->assertSee('Batas waktu pelunasan sudah lewat');

        $this->actingAs($client)
            ->post(route('payments.store', $booking->fresh()), [
                'type' => 'full',
                'amount' => 100000,
                'bank_name' => 'BCA',
                'sender_name' => 'Klien',
                'proof_image' => UploadedFile::fake()->create('lunas.jpg', 100, 'image/jpeg'),
            ])
            ->assertSessionHasNoErrors();

        $full = Payment::where('type', 'full')->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.payments.verify', $full))
            ->assertSessionHasNoErrors();

        $booking->refresh();
        $this->assertSame('fully_paid', $booking->payment_status);
        $this->assertNull($booking->payment_deadline);
    }

    public function test_waiting_verification_booking_is_not_auto_cancelled_after_deadline(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $mua = $this->makeMua();
        $service = $this->makeService($mua);
        $booking = $this->makeBooking($client, $mua, $service, [
            'payment_status' => 'waiting_verification',
            'payment_deadline' => now()->subHour(),
        ]);

        $this->artisan('bookings:cancel-expired')->assertExitCode(0);

        $booking->refresh();
        $this->assertSame('waiting_payment', $booking->status);
        $this->assertSame('waiting_verification', $booking->payment_status);
        $this->assertFalse($booking->isPaymentWindowExpired());

        // Booking unpaid yang benar-benar lewat deadline tetap dibatalkan otomatis.
        $expired = $this->makeBooking($client, $mua, $service, [
            'booking_time' => '13:00',
            'payment_deadline' => now()->subHour(),
        ]);

        $this->artisan('bookings:cancel-expired')->assertExitCode(0);

        $this->assertSame('cancelled', $expired->fresh()->status);
    }

    public function test_min_payout_and_commission_copy_follow_config_values(): void
    {
        config()->set('commission.min_payout', 75000);
        config()->set('commission.default_rate', 7);

        $mua = $this->makeMua();
        $client = User::factory()->create(['role' => 'client']);
        $service = $this->makeService($mua);
        $this->makeBooking($client, $mua, $service, [
            'status' => 'completed',
            'payment_status' => 'released_to_mua',
            'mua_earning' => 100000,
            'completed_at' => now(),
        ]);

        $payload = [
            'bank_name' => 'BCA',
            'account_number' => '123456',
            'account_holder' => $mua->name,
        ];

        $this->actingAs($mua)
            ->post(route('mua.payouts.store'), $payload + ['amount' => 60000])
            ->assertSessionHasErrors('amount');

        $this->assertDatabaseCount('payouts', 0);

        $this->actingAs($mua)
            ->post(route('mua.payouts.store'), $payload + ['amount' => 80000])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('payouts', 1);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('komisi 7%')
            ->assertSee('7%');

        $this->get(route('legal.terms'))
            ->assertOk()
            ->assertSee('komisi platform sebesar 7%')
            ->assertSee('minimal Rp75.000');
    }
}
