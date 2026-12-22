<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\MuaProfile;
use App\Models\Payment;
use App\Models\Payout;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MarketplaceFixesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake();
    }

    private function makeMua(string $status = 'verified', bool $emailVerified = true): User
    {
        $mua = User::factory()->create([
            'role' => 'mua',
            'email_verified_at' => $emailVerified ? now() : null,
        ]);

        MuaProfile::create([
            'user_id' => $mua->id,
            'studio_name' => 'Studio ' . $mua->name,
            'city' => 'Padang',
            'verification_status' => $status,
        ]);

        return $mua;
    }

    private function makeService(User $mua, array $overrides = []): Service
    {
        return Service::create(array_merge([
            'user_id' => $mua->id,
            'title' => 'Makeup Wisuda Glowing',
            'category' => 'graduation',
            'price' => 200000,
            'duration_minutes' => 60,
            'description' => 'Paket rias wisuda',
        ], $overrides));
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

    private function payPayload(string $type, float $amount, string $bank = 'BCA', string $sender = 'Klien'): array
    {
        return [
            'type' => $type,
            'amount' => $amount,
            'bank_name' => $bank,
            'sender_name' => $sender,
            'proof_image' => UploadedFile::fake()->create('bukti.jpg', 100, 'image/jpeg'),
        ];
    }

    public function test_payment_must_match_expected_amount(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $mua = $this->makeMua();
        $service = $this->makeService($mua);
        $booking = $this->makeBooking($client, $mua, $service);

        // Underpay tidak boleh lolos.
        $this->actingAs($client)
            ->post(route('payments.store', $booking), $this->payPayload('dp', 10000))
            ->assertSessionHasErrors('amount');

        $this->assertDatabaseCount('payments', 0);

        // Overpay juga ditolak.
        $this->actingAs($client)
            ->post(route('payments.store', $booking), $this->payPayload('dp', 150000))
            ->assertSessionHasErrors('amount');

        $this->assertDatabaseCount('payments', 0);

        // Nominal tepat DP 50% diterima.
        $this->actingAs($client)
            ->post(route('payments.store', $booking), $this->payPayload('dp', 100000))
            ->assertRedirect();

        $payment = Payment::firstOrFail();
        $this->assertSame('dp', $payment->type);
        $this->assertEquals(100000, (float) $payment->amount);
        $this->assertSame('waiting_verification', $booking->fresh()->payment_status);
    }

    public function test_dp_then_remaining_payment_flow_and_amount_validation(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $admin = User::factory()->create(['role' => 'admin']);
        $mua = $this->makeMua();
        $service = $this->makeService($mua);
        $booking = $this->makeBooking($client, $mua, $service);

        // Bayar DP lalu admin verifikasi.
        $this->actingAs($client)
            ->post(route('payments.store', $booking), $this->payPayload('dp', 100000));

        $dp = Payment::firstOrFail();
        $this->actingAs($admin)
            ->patch(route('admin.payments.verify', $dp))
            ->assertSessionHasNoErrors();

        $booking->refresh();
        $this->assertSame('confirmed', $booking->status);
        $this->assertSame('dp_paid', $booking->payment_status);

        // Pelunasan kurang dari sisa tagihan ditolak.
        $this->actingAs($client)
            ->post(route('payments.store', $booking), $this->payPayload('full', 50000))
            ->assertSessionHasErrors('amount');

        $this->actingAs($client)
            ->post(route('payments.store', $booking), $this->payPayload('full', 100000))
            ->assertRedirect();

        $full = Payment::where('type', 'full')->firstOrFail();
        $this->assertEquals(100000, (float) $full->amount);

        $this->actingAs($admin)
            ->patch(route('admin.payments.verify', $full))
            ->assertSessionHasNoErrors();

        $booking->refresh();
        $this->assertSame('fully_paid', $booking->payment_status);
        $this->assertMatchesRegularExpression('/^\d{4}$/', $booking->completion_code);
    }

    public function test_booking_cancelled_cannot_accept_payment(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $mua = $this->makeMua();
        $service = $this->makeService($mua);
        $booking = $this->makeBooking($client, $mua, $service, [
            'status' => 'cancelled',
        ]);

        $this->actingAs($client)
            ->post(route('payments.store', $booking), $this->payPayload('full', 200000))
            ->assertSessionHasErrors('payment');

        $this->assertDatabaseCount('payments', 0);
    }

    public function test_completion_applies_platform_commission_and_net_balance(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $mua = $this->makeMua();
        $service = $this->makeService($mua);
        $booking = $this->makeBooking($client, $mua, $service, [
            'status' => 'confirmed',
            'payment_status' => 'fully_paid',
            'completion_code' => '1234',
        ]);

        $this->actingAs($mua)
            ->post(route('bookings.complete', $booking), ['completion_code' => '1234'])
            ->assertSessionHasNoErrors();

        $booking->refresh();
        $this->assertSame('completed', $booking->status);
        $this->assertSame('released_to_mua', $booking->payment_status);
        $this->assertEquals(5, (float) $booking->commission_rate);
        $this->assertEquals(10000, (float) $booking->platform_fee);
        $this->assertEquals(190000, (float) $booking->mua_earning);

        // Saldo bersih = pendapatan setelah komisi.
        $this->assertEquals(190000, (float) $mua->fresh()->available_balance);
        $this->assertEquals(200000, (float) $mua->fresh()->gross_earnings);
        $this->assertEquals(10000, (float) $mua->fresh()->platform_fees);

        // Payout pending mengurangi saldo yang bisa ditarik.
        Payout::create([
            'user_id' => $mua->id,
            'amount' => 100000,
            'bank_name' => 'BCA',
            'account_number' => '123',
            'account_holder' => $mua->name,
            'status' => 'pending',
        ]);

        $this->assertEquals(90000, (float) $mua->fresh()->available_balance);
    }

    public function test_payout_cannot_exceed_net_balance(): void
    {
        $mua = $this->makeMua();
        $client = User::factory()->create(['role' => 'client']);
        $service = $this->makeService($mua);
        $this->makeBooking($client, $mua, $service, [
            'status' => 'completed',
            'payment_status' => 'released_to_mua',
            'commission_rate' => 5,
            'platform_fee' => 10000,
            'mua_earning' => 190000,
            'completed_at' => now(),
        ]);

        $this->actingAs($mua)
            ->post(route('mua.payouts.store'), [
                'amount' => 200000,
                'bank_name' => 'BCA',
                'account_number' => '123456',
                'account_holder' => $mua->name,
            ])
            ->assertSessionHasErrors('amount');

        $this->assertDatabaseCount('payouts', 0);

        $this->actingAs($mua)
            ->post(route('mua.payouts.store'), [
                'amount' => 100000,
                'bank_name' => 'BCA',
                'account_number' => '123456',
                'account_holder' => $mua->name,
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('payouts', 1);
    }

    public function test_unverified_mua_profile_is_hidden_and_cannot_be_booked(): void
    {
        $unverified = $this->makeMua('pending');
        $service = $this->makeService($unverified);

        $this->get(route('mua.detail', $unverified))->assertNotFound();

        $client = User::factory()->create(['role' => 'client']);
        $this->actingAs($client)
            ->post(route('bookings.store'), [
                'mua_id' => $unverified->id,
                'service_id' => $service->id,
                'booking_date' => Carbon::now()->next(Carbon::MONDAY)->toDateString(),
                'booking_time' => '10:00',
                'location_address' => 'Jl. Contoh',
            ])
            ->assertSessionHasErrors('mua_id');

        $this->assertDatabaseCount('bookings', 0);

        // Setelah verified, profil bisa diakses publik.
        MuaProfile::where('user_id', $unverified->id)->update(['verification_status' => 'verified']);
        $this->get(route('mua.detail', $unverified))->assertOk();
    }

    public function test_service_must_belong_to_selected_mua(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $muaA = $this->makeMua();
        $muaB = $this->makeMua();
        $serviceB = $this->makeService($muaB);

        $this->actingAs($client)
            ->post(route('bookings.store'), [
                'mua_id' => $muaA->id,
                'service_id' => $serviceB->id,
                'booking_date' => Carbon::now()->next(Carbon::MONDAY)->toDateString(),
                'booking_time' => '10:00',
                'location_address' => 'Jl. Contoh',
            ])
            ->assertSessionHasErrors('service_id');

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_graduation_category_filter_returns_mua(): void
    {
        $mua = $this->makeMua();
        $this->makeService($mua, ['category' => 'graduation']);

        $this->get(route('home', ['category' => 'graduation']))
            ->assertOk()
            ->assertSee('Studio ' . $mua->name);
    }

    public function test_admin_can_monitor_bookings_and_view_readonly_detail(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $client = User::factory()->create(['role' => 'client', 'name' => 'Klien Uji']);
        $mua = $this->makeMua();
        $service = $this->makeService($mua);
        $booking = $this->makeBooking($client, $mua, $service);

        $this->actingAs($admin)
            ->get(route('dashboard', ['tab' => 'bookings', 'bq' => 'Klien Uji']))
            ->assertOk()
            ->assertSee('Monitoring booking')
            ->assertSee('Klien Uji')
            ->assertSee('#GM-' . str_pad($booking->id, 5, '0', STR_PAD_LEFT));

        $this->actingAs($admin)
            ->get(route('bookings.show', $booking))
            ->assertOk()
            ->assertSee('Mode baca-saja admin')
            ->assertDontSee('Kirim bukti pembayaran');
    }

    public function test_admin_can_update_platform_bank_accounts_and_client_sees_them(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $client = User::factory()->create(['role' => 'client']);
        $mua = $this->makeMua();
        $service = $this->makeService($mua);
        $booking = $this->makeBooking($client, $mua, $service);

        $this->actingAs($admin)
            ->patch(route('admin.settings.update'), [
                'bank_accounts' => [
                    ['bank' => 'BSI', 'account' => '9988776655', 'holder' => 'PT TemuMUA Baru'],
                    ['bank' => '', 'account' => '', 'holder' => ''],
                ],
            ])
            ->assertRedirect(route('dashboard', ['tab' => 'settings']))
            ->assertSessionHasNoErrors();

        $this->assertSame([
            ['bank' => 'BSI', 'account' => '9988776655', 'holder' => 'PT TemuMUA Baru'],
        ], Setting::getJson('bank_accounts'));

        $this->actingAs($client)
            ->get(route('bookings.show', $booking))
            ->assertOk()
            ->assertSee('BSI')
            ->assertSee('9988776655')
            ->assertSee('PT TemuMUA Baru');
    }

    public function test_payment_history_shows_correct_status_and_type(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $mua = $this->makeMua();
        $service = $this->makeService($mua);
        $booking = $this->makeBooking($client, $mua, $service, [
            'payment_status' => 'waiting_verification',
        ]);
        Payment::create([
            'booking_id' => $booking->id,
            'user_id' => $client->id,
            'type' => 'dp',
            'amount' => 100000,
            'bank_name' => 'BCA',
            'sender_name' => 'Klien Uji',
            'proof_image' => 'payment_proofs/bukti.jpg',
            'status' => 'pending',
        ]);

        $this->actingAs($client)
            ->get(route('bookings.show', $booking))
            ->assertOk()
            ->assertSee('DP 50%')
            ->assertSee('Menunggu verifikasi')
            ->assertDontSee('>Ditolak<', false);
    }

    public function test_legal_pages_and_register_terms_checkbox(): void
    {
        $this->get(route('legal.terms'))->assertOk()->assertSee('Syarat &amp; Ketentuan', false);
        $this->get(route('legal.privacy'))->assertOk()->assertSee('Kebijakan Privasi');

        $payload = [
            'name' => 'Pengguna Baru',
            'email' => 'baru@example.com',
            'phone' => '08123456789',
            'role' => 'client',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $this->post(route('register'), $payload)
            ->assertSessionHasErrors('terms');
        $this->assertDatabaseMissing('users', ['email' => 'baru@example.com']);

        Notification::fake();
        $this->post(route('register'), $payload + ['terms' => '1'])
            ->assertRedirect(route('verification.notice'));

        $user = User::where('email', 'baru@example.com')->firstOrFail();
        $this->assertNotNull($user->terms_accepted_at);
    }

    public function test_changing_password_requires_current_password(): void
    {
        $user = User::factory()->create([
            'role' => 'client',
            'password' => Hash::make('password'),
        ]);

        $base = [
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone ?? '0812',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ];

        $this->actingAs($user)
            ->put(route('profile.update'), $base)
            ->assertSessionHasErrors('current_password');
        $this->assertTrue(Hash::check('password', $user->fresh()->password));

        $this->actingAs($user)
            ->put(route('profile.update'), $base + ['current_password' => 'salah'])
            ->assertSessionHasErrors('current_password');
        $this->assertTrue(Hash::check('password', $user->fresh()->password));

        $this->actingAs($user)
            ->put(route('profile.update'), $base + ['current_password' => 'password'])
            ->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('newpassword123', $user->fresh()->password));
    }

    public function test_admin_can_open_profile_from_dashboard_and_change_email(): void
    {
        Notification::fake();

        $admin = User::factory()->create([
            'role' => 'admin',
            'name' => 'Admin TemuMUA',
            'email' => 'admin-lama@example.com',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee(route('profile.edit'), false);

        $this->actingAs($admin)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Edit profil')
            ->assertSee('Admin')
            ->assertSee('admin-lama@example.com');

        $this->actingAs($admin)
            ->put(route('profile.update'), [
                'name' => 'Admin Baru',
                'email' => 'admin-baru@example.com',
                'phone' => '081299998888',
            ])
            ->assertRedirect(route('verification.notice'))
            ->assertSessionHas('message');

        $admin->refresh();

        $this->assertSame('Admin Baru', $admin->name);
        $this->assertSame('admin-baru@example.com', $admin->email);
        $this->assertSame('081299998888', $admin->phone);
        $this->assertSame('admin', $admin->role);
        $this->assertNull($admin->email_verified_at);

        Notification::assertSentTo($admin, VerifyEmail::class);
    }
}
