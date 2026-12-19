<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\MuaProfile;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MuaAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    private function makeMua(string $verificationStatus = 'verified', bool $emailVerified = true): User
    {
        $mua = User::factory()->create([
            'role' => 'mua',
            'email_verified_at' => $emailVerified ? now() : null,
        ]);

        MuaProfile::create([
            'user_id' => $mua->id,
            'studio_name' => 'Studio ' . $mua->name,
            'city' => 'Padang',
            'verification_status' => $verificationStatus,
        ]);

        return $mua;
    }

    private function makeService(User $mua, int $duration = 60): Service
    {
        return Service::create([
            'user_id' => $mua->id,
            'title' => 'Makeup Wisuda ' . $duration . ' menit',
            'category' => 'graduation',
            'price' => 200000,
            'duration_minutes' => $duration,
            'description' => 'Paket rias wisuda',
        ]);
    }

    private function makeBooking(User $client, User $mua, Service $service, string $date, array $overrides = []): Booking
    {
        return Booking::create(array_merge([
            'client_id' => $client->id,
            'mua_id' => $mua->id,
            'service_id' => $service->id,
            'booking_date' => $date,
            'booking_time' => '10:00',
            'location_address' => 'Jl. Contoh No. 1, Padang',
            'total_price' => $service->price,
            'status' => 'confirmed',
            'payment_status' => 'dp_paid',
        ], $overrides));
    }

    private function availabilityUrl(User $mua, Service $service, string $date): string
    {
        return route('mua.availability', [
            'mua' => $mua,
            'date' => $date,
            'service_id' => $service->id,
        ]);
    }

    public function test_availability_marks_booked_slots_and_ignores_cancelled_or_completed_bookings(): void
    {
        $mua = $this->makeMua();
        $service = $this->makeService($mua, 60);
        $client = User::factory()->create(['role' => 'client']);
        $date = Carbon::now()->next(Carbon::MONDAY)->toDateString();

        $this->makeBooking($client, $mua, $service, $date, [
            'booking_time' => '10:00',
            'status' => 'confirmed',
        ]);
        $this->makeBooking($client, $mua, $service, $date, [
            'booking_time' => '12:00',
            'status' => 'cancelled',
        ]);
        $this->makeBooking($client, $mua, $service, $date, [
            'booking_time' => '14:00',
            'status' => 'completed',
            'payment_status' => 'released_to_mua',
        ]);

        $response = $this->getJson($this->availabilityUrl($mua, $service, $date))
            ->assertOk()
            ->assertJsonPath('date', $date)
            ->assertJsonPath('is_open', true)
            ->assertJsonPath('open_time', '08:00')
            ->assertJsonPath('close_time', '17:00')
            ->assertJsonPath('duration_minutes', 60);

        $slots = collect($response->json('slots'))->keyBy('time');

        $this->assertSame('08:00', $slots->keys()->first());
        $this->assertSame('16:00', $slots->keys()->last());

        // Booking 10:00-11:00 memblokir slot yang beririsan.
        $this->assertFalse($slots['09:30']['available']);
        $this->assertFalse($slots['10:00']['available']);
        $this->assertFalse($slots['10:30']['available']);

        // Slot tepat setelah selesai dan slot booking batal/selesai tetap tersedia.
        $this->assertTrue($slots['11:00']['available']);
        $this->assertTrue($slots['12:00']['available']);
        $this->assertTrue($slots['14:00']['available']);

        $this->assertSame([['start' => '10:00', 'end' => '11:00']], $response->json('busy'));
    }

    public function test_expired_unpaid_waiting_payment_releases_slot_but_active_one_still_blocks(): void
    {
        $mua = $this->makeMua();
        $service = $this->makeService($mua, 60);
        $client = User::factory()->create(['role' => 'client']);
        $date = Carbon::now()->next(Carbon::MONDAY)->toDateString();

        $expiredBooking = $this->makeBooking($client, $mua, $service, $date, [
            'booking_time' => '10:00',
            'status' => 'waiting_payment',
            'payment_status' => 'unpaid',
            'payment_deadline' => now()->subMinutes(5),
        ]);
        $this->makeBooking($client, $mua, $service, $date, [
            'booking_time' => '12:00',
            'status' => 'waiting_payment',
            'payment_status' => 'unpaid',
            'payment_deadline' => now()->addHours(2),
        ]);

        $response = $this->getJson($this->availabilityUrl($mua, $service, $date))->assertOk();
        $slots = collect($response->json('slots'))->keyBy('time');

        // Booking kedaluwarsa dianggap bebas walaupun command auto-cancel belum jalan.
        $this->assertTrue($slots['10:00']['available']);
        $this->assertTrue($slots['09:30']['available']);
        $this->assertTrue($slots['10:30']['available']);

        // Booking yang masih menunggu pembayaran tetap mengunci slot.
        $this->assertFalse($slots['12:00']['available']);
        $this->assertFalse($slots['11:30']['available']);
        $this->assertFalse($slots['12:30']['available']);

        // Backend juga mengizinkan pemesanan ulang slot yang sudah kedaluwarsa...
        $this->actingAs($client)
            ->post(route('bookings.store'), [
                'mua_id' => $mua->id,
                'service_id' => $service->id,
                'booking_date' => $date,
                'booking_time' => '10:00',
                'location_address' => 'Jl. Baru No. 2',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseCount('bookings', 3);

        // Booking lama yang sudah kedaluwarsa juga tidak bisa dibayar lagi.
        $this->actingAs($client)
            ->post(route('payments.store', $expiredBooking), [])
            ->assertSessionHasErrors('payment');

        $this->assertDatabaseCount('payments', 0);

        $this->actingAs($client)
            ->get(route('bookings.show', $expiredBooking))
            ->assertOk()
            ->assertSee('Batas waktu pembayaran telah lewat')
            ->assertDontSee('Kirim bukti pembayaran');

        // ...dan tetap menolak slot yang masih dipegang booking aktif.
        $this->actingAs($client)
            ->post(route('bookings.store'), [
                'mua_id' => $mua->id,
                'service_id' => $service->id,
                'booking_date' => $date,
                'booking_time' => '12:30',
                'location_address' => 'Jl. Baru No. 3',
            ])
            ->assertSessionHasErrors('booking_time');

        $this->assertDatabaseCount('bookings', 3);
    }

    public function test_closed_day_returns_no_slots_and_booking_is_rejected(): void
    {
        $mua = $this->makeMua();
        $service = $this->makeService($mua, 60);
        $client = User::factory()->create(['role' => 'client']);
        $sunday = Carbon::now()->next(Carbon::SUNDAY)->toDateString();

        $this->getJson($this->availabilityUrl($mua, $service, $sunday))
            ->assertOk()
            ->assertJsonPath('is_open', false)
            ->assertJsonPath('slots', [])
            ->assertJsonPath('message', 'MUA libur pada hari ini. Silakan pilih tanggal lain.');

        $this->actingAs($client)
            ->post(route('bookings.store'), [
                'mua_id' => $mua->id,
                'service_id' => $service->id,
                'booking_date' => $sunday,
                'booking_time' => '10:00',
                'location_address' => 'Jl. Contoh',
            ])
            ->assertSessionHasErrors('booking_date');

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_slots_follow_selected_service_duration(): void
    {
        $mua = $this->makeMua();
        $shortService = $this->makeService($mua, 60);
        $longService = $this->makeService($mua, 120);
        $date = Carbon::now()->next(Carbon::MONDAY)->toDateString();

        $shortSlots = collect(
            $this->getJson($this->availabilityUrl($mua, $shortService, $date))
                ->assertOk()
                ->assertJsonPath('duration_minutes', 60)
                ->json('slots')
        )->keyBy('time');

        $longSlots = collect(
            $this->getJson($this->availabilityUrl($mua, $longService, $date))
                ->assertOk()
                ->assertJsonPath('duration_minutes', 120)
                ->json('slots')
        )->keyBy('time');

        $this->assertSame('16:00', $shortSlots->keys()->last());
        $this->assertSame('17:00', $shortSlots['16:00']['end_time']);

        // Paket 120 menit harus selesai sebelum 17:00, sehingga slot terakhir 15:00.
        $this->assertSame('15:00', $longSlots->keys()->last());
        $this->assertSame('17:00', $longSlots['15:00']['end_time']);
        $this->assertArrayNotHasKey('15:30', $longSlots->all());
    }

    public function test_booking_store_rejects_overlapping_confirmed_slot(): void
    {
        $mua = $this->makeMua();
        $service = $this->makeService($mua, 60);
        $client = User::factory()->create(['role' => 'client']);
        $date = Carbon::now()->next(Carbon::MONDAY)->toDateString();

        $this->makeBooking($client, $mua, $service, $date, [
            'booking_time' => '10:00',
            'status' => 'confirmed',
            'payment_status' => 'dp_paid',
        ]);

        $this->actingAs($client)
            ->post(route('bookings.store'), [
                'mua_id' => $mua->id,
                'service_id' => $service->id,
                'booking_date' => $date,
                'booking_time' => '10:30',
                'location_address' => 'Jl. Contoh',
            ])
            ->assertSessionHasErrors('booking_time');

        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_mua_detail_page_embeds_initial_availability_for_requested_date(): void
    {
        $mua = $this->makeMua();
        $service = $this->makeService($mua, 60);
        $client = User::factory()->create(['role' => 'client']);
        $date = Carbon::now()->next(Carbon::MONDAY)->toDateString();

        $this->makeBooking($client, $mua, $service, $date, ['booking_time' => '10:00']);

        $this->actingAs($client)
            ->get(route('mua.detail', [
                'mua' => $mua,
                'date' => $date,
                'service_id' => $service->id,
            ]))
            ->assertOk()
            ->assertSee('availability-panel')
            ->assertSee('id="slot-grid"', false)
            ->assertSee('Slot tersedia:')
            ->assertSee('MUA buka pukul 08:00–17:00 WIB')
            ->assertSee('"date":"' . $date . '"', false)
            ->assertSee('"available":false', false)
            ->assertSee('name="booking_time"', false);
    }

    public function test_mua_detail_ignores_past_date_query(): void
    {
        $mua = $this->makeMua();
        $this->makeService($mua, 60);
        $pastDate = Carbon::yesterday()->toDateString();

        $this->get(route('mua.detail', ['mua' => $mua, 'date' => $pastDate]))
            ->assertOk()
            ->assertDontSee('"date":"' . $pastDate . '"', false)
            ->assertSee('Pilih tanggal untuk melihat jam yang tersedia.');
    }

    public function test_unverified_mua_availability_endpoint_is_not_found(): void
    {
        $mua = $this->makeMua('pending');
        $service = $this->makeService($mua, 60);
        $date = Carbon::now()->next(Carbon::MONDAY)->toDateString();

        $this->getJson($this->availabilityUrl($mua, $service, $date))->assertNotFound();
    }

    public function test_availability_rejects_service_owned_by_another_mua_and_past_date(): void
    {
        $muaA = $this->makeMua();
        $muaB = $this->makeMua();
        $serviceA = $this->makeService($muaA, 60);
        $serviceB = $this->makeService($muaB, 60);
        $date = Carbon::now()->next(Carbon::MONDAY)->toDateString();

        $this->getJson($this->availabilityUrl($muaA, $serviceB, $date))
            ->assertStatus(422)
            ->assertJsonValidationErrors('service_id');

        $this->getJson(route('mua.availability', [
            'mua' => $muaA,
            'date' => Carbon::now()->subDay()->toDateString(),
            'service_id' => $serviceA->id,
        ]))
            ->assertStatus(422)
            ->assertJsonValidationErrors('date');
    }
}
