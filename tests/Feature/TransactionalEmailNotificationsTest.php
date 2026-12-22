<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\MuaProfile;
use App\Models\Payment;
use App\Models\Payout;
use App\Models\Service;
use App\Models\User;
use App\Notifications\TransactionalEmail;
use Carbon\Carbon;
use Illuminate\Contracts\Notifications\Dispatcher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class TransactionalEmailNotificationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake();
        Carbon::setTestNow(Carbon::parse('2026-01-05 09:00:00'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    private function makeMua(string $status = 'verified'): User
    {
        $mua = User::factory()->create([
            'role' => 'mua',
            'name' => 'MUA Ayu',
            'email_verified_at' => now(),
        ]);

        MuaProfile::create([
            'user_id' => $mua->id,
            'studio_name' => 'Studio Ayu',
            'city' => 'Padang',
            'verification_status' => $status,
        ]);

        return $mua;
    }

    private function makeService(User $mua): Service
    {
        return Service::create([
            'user_id' => $mua->id,
            'title' => 'Makeup Wisuda Glowing',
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
            'status' => 'pending',
            'payment_status' => 'unpaid',
        ], $overrides));
    }

    private function payPayload(string $type, float $amount): array
    {
        return [
            'type' => $type,
            'amount' => $amount,
            'bank_name' => 'BCA',
            'sender_name' => 'Rina',
            'proof_image' => UploadedFile::fake()->create('bukti.jpg', 100, 'image/jpeg'),
        ];
    }

    public function test_booking_submission_notifies_mua_by_email(): void
    {
        Notification::fake();

        $client = User::factory()->create(['role' => 'client', 'name' => 'Rina']);
        $mua = $this->makeMua();
        $service = $this->makeService($mua);

        $this->actingAs($client)
            ->post(route('bookings.store'), [
                'mua_id' => $mua->id,
                'service_id' => $service->id,
                'booking_date' => Carbon::now()->next(Carbon::MONDAY)->toDateString(),
                'booking_time' => '10:00',
                'location_address' => 'Jl. Contoh No. 1, Padang',
                'notes' => 'Minta riasan natural',
            ])
            ->assertRedirect(route('dashboard', ['tab' => 'bookings']))
            ->assertSessionHasNoErrors();

        $booking = Booking::firstOrFail();

        Notification::assertSentTo($mua, TransactionalEmail::class, function (TransactionalEmail $notification, array $channels) use ($booking) {
            return $channels === ['mail']
                && $notification->subject === 'Pesanan baru #GM-00001 menunggu konfirmasi'
                && $notification->heading === 'Pesanan baru masuk'
                && str_contains(implode(' ', $notification->lines), 'Rina')
                && $notification->details['Layanan'] === 'Makeup Wisuda Glowing'
                && $notification->details['Total'] === 'Rp 200.000'
                && $notification->actionUrl === route('bookings.show', $booking);
        });

        Notification::assertNotSentTo($client, TransactionalEmail::class);
    }

    public function test_mua_acceptance_notifies_client_with_payment_instructions(): void
    {
        Notification::fake();

        $client = User::factory()->create(['role' => 'client', 'name' => 'Rina']);
        $mua = $this->makeMua();
        $service = $this->makeService($mua);
        $booking = $this->makeBooking($client, $mua, $service);

        $this->actingAs($mua)
            ->patch(route('bookings.updateStatus', $booking), ['status' => 'waiting_payment'])
            ->assertSessionHasNoErrors();

        $booking->refresh();

        Notification::assertSentTo($client, TransactionalEmail::class, function (TransactionalEmail $notification) use ($booking) {
            return $notification->subject === 'Pesanan #GM-00001: selesaikan pembayaran'
                && $notification->details['DP 50%'] === 'Rp 100.000'
                && $notification->details['Batas pembayaran'] === '05 Januari 2026, 11:00 WIB'
                && isset($notification->details['Rekening tujuan 1'])
                && str_contains($notification->details['Rekening tujuan 1'], 'BCA')
                && $notification->actionUrl === route('bookings.show', $booking);
        });
    }

    public function test_cancellation_notifies_the_other_party(): void
    {
        Notification::fake();

        $client = User::factory()->create(['role' => 'client', 'name' => 'Rina']);
        $mua = $this->makeMua();
        $service = $this->makeService($mua);

        // Klien membatalkan -> MUA mendapat email.
        $clientBooking = $this->makeBooking($client, $mua, $service);

        $this->actingAs($client)
            ->patch(route('bookings.cancel', $clientBooking), [
                'cancellation_reason' => 'Acara diundur',
            ])
            ->assertSessionHasNoErrors();

        Notification::assertSentTo($mua, TransactionalEmail::class, function (TransactionalEmail $notification) {
            return $notification->subject === 'Pesanan #GM-00001 dibatalkan'
                && $notification->details['Alasan'] === 'Acara diundur'
                && str_contains(implode(' ', $notification->lines), 'Acara diundur');
        });

        // MUA menolak pengajuan pending -> Klien mendapat email.
        $muaBooking = $this->makeBooking($client, $mua, $service);

        $this->actingAs($mua)
            ->patch(route('bookings.updateStatus', $muaBooking), ['status' => 'cancelled'])
            ->assertSessionHasNoErrors();

        Notification::assertSentTo($client, TransactionalEmail::class, function (TransactionalEmail $notification) {
            return $notification->subject === 'Pesanan #GM-00002 dibatalkan'
                && $notification->details['Dibatalkan oleh'] === 'MUA (MUA Ayu)';
        });
    }

    public function test_payment_proof_upload_notifies_admins(): void
    {
        Notification::fake();

        $client = User::factory()->create(['role' => 'client', 'name' => 'Rina']);
        $admin = User::factory()->create(['role' => 'admin', 'name' => 'Admin Satu']);
        $mua = $this->makeMua();
        $service = $this->makeService($mua);
        $booking = $this->makeBooking($client, $mua, $service, [
            'status' => 'waiting_payment',
            'payment_status' => 'unpaid',
            'payment_deadline' => now()->addHours(2),
        ]);

        $this->actingAs($client)
            ->post(route('payments.store', $booking), $this->payPayload('dp', 100000))
            ->assertSessionHasNoErrors();

        Notification::assertSentTo($admin, TransactionalEmail::class, function (TransactionalEmail $notification) {
            return $notification->subject === 'Bukti pembayaran baru #GM-00001 menunggu verifikasi'
                && $notification->details['Jenis pembayaran'] === 'DP 50%'
                && $notification->details['Nominal'] === 'Rp 100.000'
                && $notification->details['Klien'] === 'Rina'
                && $notification->actionUrl === route('dashboard', ['tab' => 'payments']);
        });

        Notification::assertNotSentTo($client, TransactionalEmail::class);
        Notification::assertNotSentTo($mua, TransactionalEmail::class);
    }

    public function test_payment_verification_notifies_client_for_dp_and_full_payment(): void
    {
        Notification::fake();

        $client = User::factory()->create(['role' => 'client', 'name' => 'Rina']);
        $admin = User::factory()->create(['role' => 'admin']);
        $mua = $this->makeMua();
        $service = $this->makeService($mua);
        $booking = $this->makeBooking($client, $mua, $service, [
            'status' => 'waiting_payment',
            'payment_status' => 'unpaid',
            'payment_deadline' => now()->addHours(2),
        ]);

        $this->actingAs($client)
            ->post(route('payments.store', $booking), $this->payPayload('dp', 100000))
            ->assertSessionHasNoErrors();

        $dp = Payment::where('type', 'dp')->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.payments.verify', $dp))
            ->assertSessionHasNoErrors();

        Notification::assertSentTo($client, TransactionalEmail::class, function (TransactionalEmail $notification) {
            return $notification->subject === 'Pembayaran DP #GM-00001 terverifikasi'
                && $notification->details['Jumlah dibayar'] === 'Rp 100.000'
                && $notification->details['Sisa tagihan'] === 'Rp 100.000'
                && isset($notification->details['Batas pelunasan']);
        });

        $this->actingAs($client)
            ->post(route('payments.store', $booking->fresh()), $this->payPayload('full', 100000))
            ->assertSessionHasNoErrors();

        $full = Payment::where('type', 'full')->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.payments.verify', $full))
            ->assertSessionHasNoErrors();

        Notification::assertSentTo($client, TransactionalEmail::class, function (TransactionalEmail $notification) {
            return $notification->subject === 'Pembayaran #GM-00001 lunas dan terverifikasi'
                && $notification->details['Status pembayaran'] === 'Lunas';
        });
    }

    public function test_payment_rejection_notifies_client_with_reason_and_new_deadline(): void
    {
        Notification::fake();

        $client = User::factory()->create(['role' => 'client', 'name' => 'Rina']);
        $admin = User::factory()->create(['role' => 'admin']);
        $mua = $this->makeMua();
        $service = $this->makeService($mua);
        $booking = $this->makeBooking($client, $mua, $service, [
            'status' => 'waiting_payment',
            'payment_status' => 'unpaid',
            'payment_deadline' => now()->addHours(2),
        ]);

        $this->actingAs($client)
            ->post(route('payments.store', $booking), $this->payPayload('dp', 100000))
            ->assertSessionHasNoErrors();

        $payment = Payment::firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.payments.reject', $payment), [
                'admin_notes' => 'Bukti transfer buram',
            ])
            ->assertSessionHasNoErrors();

        Notification::assertSentTo($client, TransactionalEmail::class, function (TransactionalEmail $notification) {
            return $notification->subject === 'Pembayaran #GM-00001 ditolak'
                && $notification->details['Alasan penolakan'] === 'Bukti transfer buram'
                && $notification->details['Batas unggah ulang'] === '05 Januari 2026, 11:00 WIB';
        });
    }

    public function test_booking_completion_notifies_mua_and_client(): void
    {
        Notification::fake();

        $client = User::factory()->create(['role' => 'client', 'name' => 'Rina']);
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

        Notification::assertSentTo($mua, TransactionalEmail::class, function (TransactionalEmail $notification) {
            return $notification->subject === 'Pekerjaan #GM-00001 selesai'
                && $notification->details['Pendapatan bersih'] === 'Rp 190.000'
                && $notification->details['Komisi platform'] === '5%';
        });

        Notification::assertSentTo($client, TransactionalEmail::class, function (TransactionalEmail $notification) {
            return $notification->subject === 'Pesanan #GM-00001 selesai'
                && $notification->heading === 'Layanan selesai';
        });
    }

    public function test_payout_request_and_approval_notify_admin_and_mua(): void
    {
        Notification::fake();

        $client = User::factory()->create(['role' => 'client']);
        $admin = User::factory()->create(['role' => 'admin', 'name' => 'Admin Satu']);
        $mua = $this->makeMua();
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
                'amount' => 100000,
                'bank_name' => 'BCA',
                'account_number' => '123456789',
                'account_holder' => 'MUA Ayu',
            ])
            ->assertSessionHasNoErrors();

        Notification::assertSentTo($admin, TransactionalEmail::class, function (TransactionalEmail $notification) {
            return $notification->subject === 'Permintaan penarikan saldo baru'
                && $notification->details['Nominal'] === 'Rp 100.000'
                && $notification->details['MUA'] === 'MUA Ayu';
        });

        $payout = Payout::firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.payouts.approve', $payout), [
                'proof_image' => UploadedFile::fake()->create('transfer.jpg', 100, 'image/jpeg'),
            ])
            ->assertSessionHasNoErrors();

        Notification::assertSentTo($mua, TransactionalEmail::class, function (TransactionalEmail $notification) {
            return $notification->subject === 'Penarikan saldo Rp 100.000 disetujui'
                && $notification->details['Status'] === 'Selesai'
                && $notification->actionUrl === route('dashboard') . '#saldo';
        });
    }

    public function test_payout_rejection_notifies_mua_with_reason(): void
    {
        Notification::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $mua = $this->makeMua();

        $payout = Payout::create([
            'user_id' => $mua->id,
            'amount' => 100000,
            'bank_name' => 'BCA',
            'account_number' => '123456789',
            'account_holder' => 'MUA Ayu',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.payouts.reject', $payout), [
                'admin_notes' => 'Nama rekening tidak sesuai',
            ])
            ->assertSessionHasNoErrors();

        Notification::assertSentTo($mua, TransactionalEmail::class, function (TransactionalEmail $notification) {
            return $notification->subject === 'Penarikan saldo Rp 100.000 ditolak'
                && $notification->details['Alasan penolakan'] === 'Nama rekening tidak sesuai'
                && str_contains(implode(' ', $notification->lines), 'Saldo Anda tidak berkurang');
        });
    }

    public function test_mua_verification_result_notifies_mua(): void
    {
        Notification::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $verifiedMua = $this->makeMua('pending');
        $rejectedMua = $this->makeMua('pending');

        $this->actingAs($admin)
            ->patch(route('admin.mua.verify', $verifiedMua->muaProfile))
            ->assertSessionHasNoErrors();

        Notification::assertSentTo($verifiedMua, TransactionalEmail::class, function (TransactionalEmail $notification) {
            return $notification->subject === 'Verifikasi identitas Anda disetujui'
                && $notification->details['Status verifikasi'] === 'Terverifikasi';
        });

        $this->actingAs($admin)
            ->patch(route('admin.mua.reject', $rejectedMua->muaProfile), [
                'rejection_reason' => 'Foto KTP tidak terbaca',
            ])
            ->assertSessionHasNoErrors();

        Notification::assertSentTo($rejectedMua, TransactionalEmail::class, function (TransactionalEmail $notification) {
            return $notification->subject === 'Verifikasi identitas ditolak'
                && $notification->details['Alasan penolakan'] === 'Foto KTP tidak terbaca';
        });
    }

    public function test_email_failure_is_logged_and_booking_still_succeeds(): void
    {
        $client = User::factory()->create(['role' => 'client', 'name' => 'Rina']);
        $mua = $this->makeMua();
        $service = $this->makeService($mua);

        $this->mock(Dispatcher::class, function ($mock) {
            $mock->shouldReceive('sendNow')->andThrow(new RuntimeException('SMTP down'));
        });

        Log::spy();

        $this->actingAs($client)
            ->post(route('bookings.store'), [
                'mua_id' => $mua->id,
                'service_id' => $service->id,
                'booking_date' => Carbon::now()->next(Carbon::MONDAY)->toDateString(),
                'booking_time' => '10:00',
                'location_address' => 'Jl. Contoh No. 1, Padang',
            ])
            ->assertRedirect(route('dashboard', ['tab' => 'bookings']))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('bookings', 1);

        Log::shouldHaveReceived('error')
            ->withArgs(function (string $message, array $context) use ($mua) {
                return str_contains($message, 'Gagal mengirim email transaksional')
                    && ($context['email'] ?? null) === $mua->email
                    && str_contains((string) ($context['error'] ?? ''), 'SMTP down');
            })
            ->once();
    }

    public function test_transactional_email_view_renders_branded_content(): void
    {
        $user = User::factory()->create(['name' => 'Rina']);

        $notification = new TransactionalEmail(
            subject: 'Pesanan baru #GM-00001',
            heading: 'Pesanan baru masuk',
            lines: ['Ada pengajuan reservasi baru.'],
            details: ['Kode pesanan' => '#GM-00001', 'Total' => 'Rp 200.000'],
            actionText: 'Lihat detail pesanan',
            actionUrl: 'http://localhost/bookings/1',
        );

        $mail = $notification->toMail($user);

        $this->assertSame('Pesanan baru #GM-00001', $mail->subject);
        $this->assertSame('emails.transactional', $mail->view);

        $html = (string) $mail->render();

        $this->assertStringContainsString('TemuMUA', $html);
        $this->assertStringContainsString('Halo Rina,', $html);
        $this->assertStringContainsString('Pesanan baru masuk', $html);
        $this->assertStringContainsString('#GM-00001', $html);
        $this->assertStringContainsString('Rp 200.000', $html);
        $this->assertStringContainsString('Lihat detail pesanan', $html);
        $this->assertStringContainsString('http://localhost/bookings/1', $html);
    }
}
