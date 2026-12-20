<?php

namespace App\Console\Commands;

use App\Models\MuaProfile;
use App\Models\Payment;
use App\Models\Payout;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Throwable;

class MigrateSensitiveFiles extends Command
{
    protected $signature = 'storage:migrate-sensitive
                            {--dry-run : Tampilkan berkas yang akan dipindahkan tanpa mengubah apa pun}
                            {--keep-source : Salin berkas tetapi jangan hapus dari disk lama}
                            {--force : Jalankan tanpa konfirmasi}';

    protected $description = 'Pindahkan foto KTP, bukti transfer, dan bukti payout dari disk publik ke disk privat.';

    public function handle(): int
    {
        $target = (string) config('filesystems.sensitive_disk', 'local');
        $sources = $this->sourceDisks($target);

        if ($sources === []) {
            $this->warn('Disk sumber dan disk privat sama. Tidak ada yang perlu dipindahkan.');

            return self::SUCCESS;
        }

        $paths = $this->sensitivePaths();

        if ($paths->isEmpty()) {
            $this->info('Tidak ada berkas sensitif yang tercatat di database.');

            return self::SUCCESS;
        }

        $this->line('Disk privat tujuan: <comment>'.$target.'</comment>');
        $this->line('Disk sumber: <comment>'.implode(', ', $sources).'</comment>');
        $this->line('Jumlah berkas: <comment>'.$paths->count().'</comment>');

        if ($this->option('dry-run')) {
            $paths->each(fn (string $path) => $this->line('  - '.$path));
            $this->info('Mode dry-run: tidak ada berkas yang diubah.');

            return self::SUCCESS;
        }

        if (! $this->option('force') && ! $this->confirm('Pindahkan berkas sensitif ke disk privat sekarang?', true)) {
            return self::SUCCESS;
        }

        $moved = 0;
        $skipped = 0;
        $failed = 0;

        foreach ($paths as $path) {
            if (Storage::disk($target)->exists($path)) {
                $this->line('  = sudah ada di disk privat: '.$path);
                $skipped++;

                if (! $this->option('keep-source')) {
                    $this->deleteFromSources($path, $sources);
                }

                continue;
            }

            $source = $this->firstSourceContaining($path, $sources);

            if ($source === null) {
                $this->line('  ! tidak ditemukan: '.$path);
                $skipped++;

                continue;
            }

            try {
                $stream = Storage::disk($source)->readStream($path);

                if ($stream === null) {
                    throw new \RuntimeException('Tidak dapat membaca berkas.');
                }

                Storage::disk($target)->writeStream($path, $stream);

                if (is_resource($stream)) {
                    fclose($stream);
                }

                if (! Storage::disk($target)->exists($path)) {
                    throw new \RuntimeException('Berkas tidak ditemukan di disk privat setelah disalin.');
                }

                if (! $this->option('keep-source')) {
                    $this->deleteFromSources($path, $sources);
                }

                $this->line('  + dipindahkan: '.$path);
                $moved++;
            } catch (Throwable $e) {
                $this->error('  x gagal: '.$path.' ('.$e->getMessage().')');
                $failed++;
            }
        }

        $this->newLine();
        $this->info("Selesai. Dipindahkan: {$moved}, dilewati: {$skipped}, gagal: {$failed}.");

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }

    /**
     * @return array<int, string>
     */
    private function sourceDisks(string $target): array
    {
        return array_values(array_unique(array_filter([
            (string) config('filesystems.default'),
            'public',
        ], fn (string $disk) => $disk !== '' && $disk !== $target)));
    }

    /**
     * @return Collection<int, string>
     */
    private function sensitivePaths()
    {
        return collect()
            ->merge(Payment::query()->whereNotNull('proof_image')->pluck('proof_image'))
            ->merge(Payout::query()->whereNotNull('proof_image')->pluck('proof_image'))
            ->merge(MuaProfile::query()->whereNotNull('id_card_url')->pluck('id_card_url'))
            ->filter(fn ($path) => is_string($path) && $path !== '' && ! str_starts_with($path, 'http'))
            ->unique()
            ->values();
    }

    /**
     * @param  array<int, string>  $sources
     */
    private function firstSourceContaining(string $path, array $sources): ?string
    {
        foreach ($sources as $disk) {
            try {
                if (Storage::disk($disk)->exists($path)) {
                    return $disk;
                }
            } catch (Throwable) {
                // Lewati disk yang tidak dapat diakses.
            }
        }

        return null;
    }

    /**
     * @param  array<int, string>  $sources
     */
    private function deleteFromSources(string $path, array $sources): void
    {
        foreach ($sources as $disk) {
            try {
                if (Storage::disk($disk)->exists($path)) {
                    Storage::disk($disk)->delete($path);
                }
            } catch (Throwable) {
                $this->warn('  ! gagal menghapus dari disk '.$disk.': '.$path);
            }
        }
    }
}
