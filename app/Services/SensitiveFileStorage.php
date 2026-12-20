<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SensitiveFileStorage
{
    /**
     * Disk privat yang dipakai untuk berkas sensitif.
     */
    public function disk(): string
    {
        return (string) config('filesystems.sensitive_disk', 'local');
    }

    /**
     * Simpan berkas sensitif ke disk privat.
     */
    public function store(UploadedFile $file, string $directory): string
    {
        $path = $file->store($directory, $this->disk());

        if (! is_string($path) || $path === '') {
            throw new \RuntimeException('Berkas sensitif gagal disimpan ke penyimpanan privat.');
        }

        return $path;
    }

    /**
     * Apakah berkas ada di disk privat?
     */
    public function exists(string $path): bool
    {
        try {
            return Storage::disk($this->disk())->exists($path);
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * Hapus berkas sensitif dari disk privat maupun lokasi lama (public).
     * Kegagalan pada salah satu disk tidak menggagalkan proses utama.
     */
    public function delete(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        foreach ($this->candidateDisks() as $disk) {
            try {
                if (Storage::disk($disk)->exists($path)) {
                    Storage::disk($disk)->delete($path);
                }
            } catch (\Throwable) {
                // Abaikan kegagalan disk lain agar transaksi utama tetap aman.
            }
        }
    }

    /**
     * Stream berkas privat tanpa mengekspos URL penyimpanan.
     */
    public function response(string $path): StreamedResponse
    {
        return Storage::disk($this->disk())->response($path, null, [
            'Cache-Control' => 'private, max-age=300',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * URL lama untuk berkas yang sudah terlanjur diunggah ke disk publik.
     * Dipakai sebagai fallback agar riwayat transaksi lama tetap bisa dibuka.
     */
    public function legacyUrl(string $path): ?string
    {
        try {
            if (config('filesystems.disks.supabase.url') && Storage::disk('supabase')->exists($path)) {
                return Storage::disk('supabase')->url($path);
            }

            if (Storage::disk('public')->exists($path)) {
                return Storage::disk('public')->url($path);
            }
        } catch (\Throwable) {
            // Abaikan; berkas legacy tidak tersedia.
        }

        return null;
    }

    /**
     * @return array<int, string>
     */
    private function candidateDisks(): array
    {
        return array_values(array_unique([
            $this->disk(),
            'supabase',
            'public',
        ]));
    }
}
