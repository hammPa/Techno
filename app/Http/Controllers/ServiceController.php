<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Harga paket minimal: DP 50% harus tetap memenuhi nominal pembayaran
     * minimal yang diterima PaymentController.
     */
    private function minimumPrice(): float
    {
        return 2 * (float) config('payment.min_payment_amount', 10000);
    }

    /**
     * Aturan validasi paket riasan.
     *
     * @return array<string, array<int, string>>
     */
    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'in:wedding,graduation,engagement,photoshoot,other'],
            'price' => ['required', 'numeric', 'min:' . $this->minimumPrice()],
            'duration_minutes' => ['required', 'integer', 'min:15'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function messages(): array
    {
        return [
            'price.min' => 'Harga paket minimal Rp ' . number_format($this->minimumPrice(), 0, ',', '.')
                . ' agar DP 50% memenuhi batas pembayaran minimal Rp '
                . number_format((float) config('payment.min_payment_amount', 10000), 0, ',', '.') . '.',
        ];
    }

    /**
     * Menyimpan paket riasan baru milik MUA yang sedang login.
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(), $this->messages());

        // Simpan langsung melalui relasi services milik user yang login
        auth()->user()->services()->create($validated);

        return back()->with('success', 'Paket riasan berhasil ditambahkan!');
    }

    /**
     * Tampilkan halaman formulir edit paket layanan.
     */
    public function edit(Service $service)
    {
        // Cegah MUA lain mengakses/mengedit paket yang bukan miliknya
        if ($service->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah paket ini.');
        }

        return view('partials.mua.edit', compact('service'));
    }

    /**
     * Simpan perubahan paket layanan ke database.
     */
    public function update(Request $request, Service $service)
    {
        if ($service->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah paket ini.');
        }

        $validated = $request->validate($this->rules(), $this->messages());

        $service->update($validated);

        return redirect()->route('dashboard')->with('success', 'Paket riasan berhasil diperbarui!');
    }

    /**
     * Menghapus paket riasan milik MUA.
     */
    public function destroy(Service $service)
    {
        // Pastikan hanya pemilik paket (MUA yang bersangkutan) yang boleh menghapus
        if ($service->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus paket ini.');
        }

        // Paket yang sudah pernah dibooking tidak boleh dihapus agar riwayat
        // booking, pembayaran, dan ulasan klien tidak ikut terhapus.
        if ($service->bookings()->exists()) {
            return back()->withErrors([
                'service' => 'Paket ini sudah memiliki riwayat reservasi sehingga tidak dapat dihapus. Perbarui detail paketnya atau biarkan tetap tampil agar riwayat klien tidak hilang.',
            ]);
        }

        try {
            $service->delete();
        } catch (QueryException $e) {
            // Jaga-jaga jika booking baru dibuat tepat sebelum penghapusan.
            return back()->withErrors([
                'service' => 'Paket ini baru saja dipakai pada reservasi sehingga tidak dapat dihapus. Silakan coba lagi nanti.',
            ]);
        }

        return back()->with('success', 'Paket riasan berhasil dihapus.');
    }
}