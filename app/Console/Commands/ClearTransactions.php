<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ClearTransactions extends Command
{
    protected $signature = 'transactions:clear
        {--force : Jalankan tanpa konfirmasi}
        {--with-files : Hapus juga file bukti transfer di storage}
        {--with-catalog : Hapus juga layanan, portofolio, dan jadwal MUA}';

    protected $description = 'Menghapus semua data transaksi (booking, pembayaran, payout, ulasan) dengan tetap menyisakan data pengguna';

    public function handle(): int
    {
        $tables = [
            'reviews' => 'Ulasan',
            'payments' => 'Pembayaran',
            'payouts' => 'Penarikan dana',
            'bookings' => 'Booking',
        ];

        if ($this->option('with-catalog')) {
            $tables += [
                'services' => 'Paket layanan',
                'portfolios' => 'Portofolio',
                'mua_schedules' => 'Jadwal MUA',
            ];
        }

        $this->warn('Data berikut akan DIHAPUS PERMANEN:');
        foreach ($tables as $table => $label) {
            $count = DB::table($table)->count();
            $this->line(" - {$label} ({$table}): {$count} baris");
        }

        if ($this->option('with-files')) {
            $this->line(' - File bukti transfer di storage (payment_proofs, payout_proofs)');
        }

        $preserved = $this->option('with-catalog')
            ? 'users, mua_profiles, settings'
            : 'users, mua_profiles, services, portfolios, mua_schedules, settings';
        $this->line("Data yang TETAP disimpan: {$preserved}.");

        if (! $this->option('force') && ! $this->confirm('Lanjutkan menghapus data transaksi?', false)) {
            $this->info('Dibatalkan. Tidak ada data yang dihapus.');

            return Command::SUCCESS;
        }

        $deleted = DB::transaction(function () use ($tables) {
            $counts = [];

            foreach (array_keys($tables) as $table) {
                $counts[$table] = DB::table($table)->delete();
            }

            return $counts;
        });

        $this->resetAutoIncrement(array_keys($tables));

        if ($this->option('with-files')) {
            $this->deleteProofFiles();
        }

        $this->newLine();
        $this->info('Data transaksi berhasil dihapus:');
        foreach ($deleted as $table => $count) {
            $this->line(" - {$table}: {$count} baris");
        }

        $this->newLine();
        $this->info('Selesai. Data pengguna dan data master yang dipilih tetap aman.');

        return Command::SUCCESS;
    }

    private function resetAutoIncrement(array $tables): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            foreach ($tables as $table) {
                DB::statement("ALTER TABLE `{$table}` AUTO_INCREMENT = 1");
            }

            return;
        }

        if ($driver === 'sqlite' && Schema::hasTable('sqlite_sequence')) {
            DB::table('sqlite_sequence')->whereIn('name', $tables)->delete();
        }
    }

    private function deleteProofFiles(): void
    {
        $sensitiveDisk = (string) config('filesystems.sensitive_disk', 'local');
        $disks = array_values(array_unique([$sensitiveDisk, (string) config('filesystems.default')]));

        foreach ($disks as $disk) {
            try {
                $filesDeleted = 0;

                foreach (['payment_proofs', 'payout_proofs'] as $directory) {
                    $files = Storage::disk($disk)->allFiles($directory);

                    if ($files !== []) {
                        Storage::disk($disk)->delete($files);
                        $filesDeleted += count($files);
                    }
                }

                $this->info("File bukti transfer di disk {$disk} dihapus: {$filesDeleted} file.");
            } catch (\Throwable $e) {
                $this->warn("Gagal menghapus sebagian/semua file bukti transfer di disk {$disk}: " . $e->getMessage());
            }
        }
    }
}
