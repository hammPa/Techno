<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\MuaProfile;
use App\Models\Payment;
use App\Models\Payout;
use App\Models\Portfolio;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClearTransactionsCommandTest extends TestCase
{
    use RefreshDatabase;

    private function seedData(): array
    {
        $client = User::factory()->create(['role' => 'client']);
        $mua = User::factory()->create(['role' => 'mua']);

        MuaProfile::create([
            'user_id' => $mua->id,
            'studio_name' => 'Studio Uji',
            'city' => 'Padang',
            'verification_status' => 'verified',
        ]);

        $service = Service::create([
            'user_id' => $mua->id,
            'title' => 'Makeup Wisuda',
            'category' => 'graduation',
            'price' => 200000,
            'duration_minutes' => 60,
        ]);

        Portfolio::create([
            'user_id' => $mua->id,
            'title' => 'Karya 1',
            'image_url' => 'portfolios/karya.jpg',
        ]);

        $booking = Booking::create([
            'client_id' => $client->id,
            'mua_id' => $mua->id,
            'service_id' => $service->id,
            'booking_date' => now()->next('Monday')->toDateString(),
            'booking_time' => '10:00',
            'location_address' => 'Jl. Uji',
            'total_price' => 200000,
            'status' => 'completed',
            'payment_status' => 'released_to_mua',
        ]);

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
            'account_number' => '123',
            'account_holder' => $mua->name,
            'status' => 'pending',
        ]);

        Review::create([
            'booking_id' => $booking->id,
            'client_id' => $client->id,
            'mua_id' => $mua->id,
            'rating' => 5,
            'comment' => 'Bagus',
        ]);

        return [$client, $mua];
    }

    public function test_clears_transactions_but_keeps_users_and_master_data(): void
    {
        [$client, $mua] = $this->seedData();

        $this->artisan('transactions:clear', ['--force' => true])
            ->assertSuccessful();

        $this->assertDatabaseCount('bookings', 0);
        $this->assertDatabaseCount('payments', 0);
        $this->assertDatabaseCount('payouts', 0);
        $this->assertDatabaseCount('reviews', 0);

        // Data pengguna dan katalog tetap ada.
        $this->assertDatabaseHas('users', ['id' => $client->id]);
        $this->assertDatabaseHas('users', ['id' => $mua->id]);
        $this->assertDatabaseHas('mua_profiles', ['user_id' => $mua->id]);
        $this->assertDatabaseCount('services', 1);
        $this->assertDatabaseCount('portfolios', 1);
    }

    public function test_can_also_clear_catalog_and_files(): void
    {
        Storage::fake();
        Storage::fake(config('filesystems.sensitive_disk'));

        Storage::disk(config('filesystems.sensitive_disk'))->put('payment_proofs/bukti.jpg', 'dummy');
        Storage::disk(config('filesystems.sensitive_disk'))->put('payout_proofs/struk.jpg', 'dummy');

        [$client, $mua] = $this->seedData();

        $this->artisan('transactions:clear', [
            '--force' => true,
            '--with-files' => true,
            '--with-catalog' => true,
        ])->assertSuccessful();

        $this->assertDatabaseCount('bookings', 0);
        $this->assertDatabaseCount('services', 0);
        $this->assertDatabaseCount('portfolios', 0);
        $this->assertDatabaseHas('users', ['id' => $client->id]);
        $this->assertDatabaseHas('users', ['id' => $mua->id]);
        Storage::disk(config('filesystems.sensitive_disk'))->assertMissing('payment_proofs/bukti.jpg');
        Storage::disk(config('filesystems.sensitive_disk'))->assertMissing('payout_proofs/struk.jpg');
    }

    public function test_cancelled_when_not_confirmed(): void
    {
        $this->seedData();

        $this->artisan('transactions:clear')
            ->expectsConfirmation('Lanjutkan menghapus data transaksi?', 'no')
            ->assertSuccessful();

        $this->assertDatabaseCount('bookings', 1);
        $this->assertDatabaseCount('payments', 1);
    }
}
