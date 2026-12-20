<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Lindungi riwayat transaksi dari perubahan/penghapusan paket layanan.
     *
     * - Simpan snapshot durasi paket di booking agar perubahan durasi tidak
     *   menggeser slot booking yang sudah dibuat.
     * - Ubah foreign key service_id menjadi RESTRICT agar paket yang sudah
     *   pernah dibooking tidak bisa dihapus (dan menghapus riwayat).
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->unsignedInteger('duration_minutes')->nullable()->after('service_id');
        });

        // Backfill booking lama dengan durasi paket saat migrasi dijalankan.
        DB::table('bookings')->update([
            'duration_minutes' => DB::raw(
                '(select duration_minutes from services where services.id = bookings.service_id)'
            ),
        ]);

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->foreign('service_id')->references('id')->on('services')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->foreign('service_id')->references('id')->on('services')->cascadeOnDelete();
            $table->dropColumn('duration_minutes');
        });
    }
};
