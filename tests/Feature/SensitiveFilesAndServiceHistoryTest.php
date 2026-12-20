<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\MuaProfile;
use App\Models\Payment;
use App\Models\Payout;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SensitiveFilesAndServiceHistoryTest extends TestCase
{
    use RefreshDatabase;

    private function makeMua(): User
    {
        $mua = User::factory()->create([
            'role' => 'mua',
            'email_verified_at' => now(),
        ]);

        MuaProfile::create([
            'user_id' => $mua->id,
            'studio_name' => 'Studio '.$mua->name,
            'city' => 'Padang',
            'verification_status' => 'verified',
        ]);

        return $mua;
    }

    private function makeService(User $mua, array $overrides = []): Service
    {
        return Service::create(array_merge([
            'user_id' => $mua->id,
            'title' => 'Makeup Wisuda',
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
            'duration_minutes' => $service->duration_minutes,
            'booking_date' => now()->next('Monday')->toDateString(),
            'booking_time' => '10:00',
            'location_address' => 'Jl. Uji No. 1',
            'total_price' => $service->price,
            'status' => 'confirmed',
            'payment_status' => 'fully_paid',
        ], $overrides));
    }

    public function test_id_card_is_only_accessible_to_owner_and_admin(): void
    {
        Storage::fake(config('filesystems.sensitive_disk'));

        $mua = $this->makeMua();
        $profile = $mua->muaProfile;
        $profile->update(['id_card_url' => 'id_cards/ktp.jpg']);
        Storage::disk(config('filesystems.sensitive_disk'))->put('id_cards/ktp.jpg', 'dummy');

        $admin = User::factory()->create(['role' => 'admin']);
        $otherClient = User::factory()->create(['role' => 'client']);

        $this->actingAs($mua)->get(route('files.id-card', $profile))->assertOk();
        $this->actingAs($admin)->get(route('files.id-card', $profile))->assertOk();
        $this->actingAs($otherClient)->get(route('files.id-card', $profile))->assertForbidden();
    }

    public function test_payment_proof_is_only_accessible_to_related_parties(): void
    {
        Storage::fake(config('filesystems.sensitive_disk'));

        $mua = $this->makeMua();
        $client = User::factory()->create(['role' => 'client']);
        $otherClient = User::factory()->create(['role' => 'client']);
        $admin = User::factory()->create(['role' => 'admin']);
        $service = $this->makeService($mua);
        $booking = $this->makeBooking($client, $mua, $service);

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'user_id' => $client->id,
            'type' => 'full',
            'amount' => 200000,
            'bank_name' => 'BCA',
            'sender_name' => $client->name,
            'proof_image' => 'payment_proofs/bukti.jpg',
            'status' => 'pending',
        ]);

        Storage::disk(config('filesystems.sensitive_disk'))->put('payment_proofs/bukti.jpg', 'dummy');

        $this->actingAs($client)->get(route('files.payment-proof', $payment))->assertOk();
        $this->actingAs($admin)->get(route('files.payment-proof', $payment))->assertOk();
        $this->actingAs($mua)->get(route('files.payment-proof', $payment))->assertForbidden();
        $this->actingAs($otherClient)->get(route('files.payment-proof', $payment))->assertForbidden();
    }

    public function test_payout_proof_is_only_accessible_to_owner_and_admin(): void
    {
        Storage::fake(config('filesystems.sensitive_disk'));

        $mua = $this->makeMua();
        $otherMua = $this->makeMua();

        $payout = Payout::create([
            'user_id' => $mua->id,
            'amount' => 100000,
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'account_holder' => $mua->name,
            'status' => 'completed',
            'proof_image' => 'payout_proofs/struk.jpg',
        ]);

        Storage::disk(config('filesystems.sensitive_disk'))->put('payout_proofs/struk.jpg', 'dummy');

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($mua)->get(route('files.payout-proof', $payout))->assertOk();
        $this->actingAs($admin)->get(route('files.payout-proof', $payout))->assertOk();
        $this->actingAs($otherMua)->get(route('files.payout-proof', $payout))->assertForbidden();
    }

    public function test_service_with_booking_history_cannot_be_deleted(): void
    {
        $mua = $this->makeMua();
        $client = User::factory()->create(['role' => 'client']);
        $service = $this->makeService($mua);
        $booking = $this->makeBooking($client, $mua, $service);

        $this->actingAs($mua)
            ->delete(route('services.destroy', $service))
            ->assertSessionHasErrors('service');

        $this->assertDatabaseHas('services', ['id' => $service->id]);
        $this->assertDatabaseHas('bookings', ['id' => $booking->id]);
    }

    public function test_service_without_booking_history_can_be_deleted(): void
    {
        $mua = $this->makeMua();
        $service = $this->makeService($mua);

        $this->actingAs($mua)
            ->delete(route('services.destroy', $service))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }

    public function test_existing_booking_keeps_its_duration_after_service_duration_changes(): void
    {
        $mua = $this->makeMua();
        $client = User::factory()->create(['role' => 'client']);
        $service = $this->makeService($mua, ['duration_minutes' => 60]);
        $date = now()->next('Monday')->toDateString();

        $this->makeBooking($client, $mua, $service, [
            'booking_date' => $date,
            'duration_minutes' => 60,
        ]);

        // Durasi paket diubah setelah booking dibuat.
        $service->update(['duration_minutes' => 120]);

        $response = $this->getJson(route('mua.availability', [
            'mua' => $mua,
            'date' => $date,
            'service_id' => $service->id,
        ]));

        $response->assertOk();

        $slot = collect($response->json('slots'))->firstWhere('time', '11:00');

        $this->assertNotNull($slot);
        // Slot 11:00 tetap tersedia karena booking lama memakai durasi 60 menit
        // (10:00-11:00), bukan durasi baru 120 menit.
        $this->assertTrue($slot['available']);
    }

    public function test_service_price_must_allow_minimum_dp_payment(): void
    {
        $mua = $this->makeMua();

        $this->actingAs($mua)
            ->post(route('services.store'), [
                'title' => 'Makeup Murah',
                'category' => 'graduation',
                'price' => 15000,
                'duration_minutes' => 60,
            ])
            ->assertSessionHasErrors('price');

        $this->assertDatabaseMissing('services', ['title' => 'Makeup Murah']);

        $this->actingAs($mua)
            ->post(route('services.store'), [
                'title' => 'Makeup Standar',
                'category' => 'graduation',
                'price' => 20000,
                'duration_minutes' => 60,
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('services', [
            'user_id' => $mua->id,
            'title' => 'Makeup Standar',
        ]);
    }

    public function test_command_moves_sensitive_files_from_public_to_private_disk(): void
    {
        Storage::fake('public');
        Storage::fake(config('filesystems.sensitive_disk'));
        config(['filesystems.default' => 'public']);

        Storage::disk('public')->put('id_cards/ktp.jpg', 'dummy');
        Storage::disk('public')->put('payment_proofs/bukti.jpg', 'dummy');
        Storage::disk('public')->put('payout_proofs/struk.jpg', 'dummy');

        $mua = $this->makeMua();
        $client = User::factory()->create(['role' => 'client']);
        $service = $this->makeService($mua);
        $booking = $this->makeBooking($client, $mua, $service);

        $mua->muaProfile->update(['id_card_url' => 'id_cards/ktp.jpg']);

        Payment::create([
            'booking_id' => $booking->id,
            'user_id' => $client->id,
            'type' => 'full',
            'amount' => 200000,
            'bank_name' => 'BCA',
            'sender_name' => $client->name,
            'proof_image' => 'payment_proofs/bukti.jpg',
            'status' => 'verified',
        ]);

        Payout::create([
            'user_id' => $mua->id,
            'amount' => 100000,
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'account_holder' => $mua->name,
            'status' => 'completed',
            'proof_image' => 'payout_proofs/struk.jpg',
        ]);

        $this->artisan('storage:migrate-sensitive', ['--force' => true])
            ->assertSuccessful();

        $private = Storage::disk(config('filesystems.sensitive_disk'));

        $private->assertExists('id_cards/ktp.jpg');
        $private->assertExists('payment_proofs/bukti.jpg');
        $private->assertExists('payout_proofs/struk.jpg');

        Storage::disk('public')->assertMissing('id_cards/ktp.jpg');
        Storage::disk('public')->assertMissing('payment_proofs/bukti.jpg');
        Storage::disk('public')->assertMissing('payout_proofs/struk.jpg');
    }

    public function test_booking_redirects_client_to_their_reservations_tab(): void
    {
        $mua = $this->makeMua();
        $client = User::factory()->create(['role' => 'client']);
        $service = $this->makeService($mua);
        $date = now()->next('Monday')->toDateString();

        $this->actingAs($client)
            ->post(route('bookings.store'), [
                'mua_id' => $mua->id,
                'service_id' => $service->id,
                'booking_date' => $date,
                'booking_time' => '09:00',
                'location_address' => 'Jl. Uji No. 1',
            ])
            ->assertRedirect(route('dashboard', ['tab' => 'bookings']));
    }
}
