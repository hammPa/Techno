<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->decimal('commission_rate', 5, 2)->default(5.00)->after('payment_status');
            $table->decimal('platform_fee', 12, 2)->nullable()->after('commission_rate');
            $table->decimal('mua_earning', 12, 2)->nullable()->after('platform_fee');
            $table->timestamp('completed_at')->nullable()->after('mua_earning');
        });

        // Backfill booking lama yang sudah selesai agar saldo MUA langsung memakai nilai bersih.
        $defaultRate = (float) config('commission.default_rate', 5);

        DB::table('bookings')
            ->where('status', 'completed')
            ->orderBy('id')
            ->chunkById(100, function ($bookings) use ($defaultRate) {
                foreach ($bookings as $booking) {
                    $total = (float) $booking->total_price;
                    $fee = round($total * $defaultRate / 100, 2);

                    DB::table('bookings')->where('id', $booking->id)->update([
                        'commission_rate' => $defaultRate,
                        'platform_fee' => $fee,
                        'mua_earning' => round($total - $fee, 2),
                        'completed_at' => $booking->updated_at ?? $booking->created_at ?? now(),
                    ]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['commission_rate', 'platform_fee', 'mua_earning', 'completed_at']);
        });
    }
};
