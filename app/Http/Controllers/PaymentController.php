<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    /**
     * Klien mengunggah bukti transfer
     */
    public function store(Request $request, Booking $booking)
    {
        if ($booking->client_id !== auth()->id()) {
            abort(403);
        }

        if (! $booking->isPayable()) {
            if ($booking->isPaymentWindowExpired()) {
                return back()->withErrors(['payment' => 'Batas waktu pembayaran telah lewat. Silakan ajukan booking baru atau pilih jadwal lain.']);
            }

            return back()->withErrors(['payment' => 'Pembayaran tidak dapat dilakukan untuk status pesanan ini.']);
        }

        // Cek apakah masih ada pembayaran yang statusnya 'pending'
        $hasPendingPayment = $booking->payments()->where('status', 'pending')->exists();
        if ($hasPendingPayment) {
            return back()->withErrors(['payment' => 'Bukti pembayaran sedang diproses oleh admin. Mohon tunggu verifikasi.']);
        }

        $validated = $request->validate([
            'type' => 'required|in:dp,full',
            'amount' => 'required|numeric|min:10000',
            'bank_name' => 'required|string|max:50',
            'sender_name' => 'required|string|max:100',
            'proof_image' => 'required|image|mimes:jpeg,png,jpg|max:3072',
        ]);

        // DP hanya boleh sekali, saat booking masih belum dibayar sama sekali.
        if ($validated['type'] === 'dp') {
            $hasVerifiedDp = $booking->payments()
                ->where('type', 'dp')
                ->where('status', 'verified')
                ->exists();

            if ($hasVerifiedDp || $booking->payment_status !== 'unpaid') {
                return back()->withInput()->withErrors([
                    'type' => 'DP hanya dapat dibayar sekali di awal reservasi.',
                ]);
            }
        }

        $expectedAmount = $booking->expectedPaymentAmount($validated['type']);

        if ($expectedAmount <= 0) {
            return back()->withErrors(['payment' => 'Tidak ada tagihan yang perlu dibayar untuk pesanan ini.']);
        }

        if (abs((float) $validated['amount'] - $expectedAmount) > 0.01) {
            return back()->withInput()->withErrors([
                'amount' => 'Nominal transfer harus tepat Rp '.number_format($expectedAmount, 0, ',', '.')
                    .' sesuai tagihan. Silakan sesuaikan nominal transfer Anda.',
            ]);
        }

        $path = $request->file('proof_image')->store('payment_proofs');

        DB::transaction(function () use ($booking, $validated, $path, $expectedAmount) {
            Payment::create([
                'booking_id' => $booking->id,
                'user_id' => auth()->id(),
                'type' => $validated['type'],
                'amount' => $expectedAmount,
                'bank_name' => $validated['bank_name'],
                'sender_name' => $validated['sender_name'],
                'proof_image' => $path,
                'status' => 'pending',
            ]);

            $booking->update([
                'payment_status' => 'waiting_verification',
            ]);
        });

        return back()->with('success', 'Bukti transfer berhasil dikirim. Menunggu verifikasi admin!');
    }

    /**
     * Verifikasi bukti pembayaran oleh Admin
     */
    public function verify(Request $request, Payment $payment)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses terbatas untuk admin.');
        }

        if ($payment->status !== 'pending') {
            return back()->withErrors(['error' => 'Pembayaran ini sudah diproses sebelumnya.']);
        }

        $booking = $payment->booking;

        if (! $booking || in_array($booking->status, ['cancelled', 'completed'], true)) {
            return back()->withErrors(['error' => 'Pembayaran tidak dapat diverifikasi karena status pesanan sudah tidak aktif.']);
        }

        // Pastikan nominal yang ditransfer benar-benar sesuai tagihan.
        $expectedAmount = $booking->expectedPaymentAmount($payment->type);

        if (abs((float) $payment->amount - $expectedAmount) > 0.01) {
            return back()->withErrors([
                'error' => 'Nominal pembayaran tidak sesuai tagihan. Tagihan saat ini Rp '
                    .number_format($expectedAmount, 0, ',', '.').', sedangkan bukti transfer Rp '
                    .number_format((float) $payment->amount, 0, ',', '.').'.',
            ]);
        }

        if ($payment->type === 'dp') {
            $hasOtherVerifiedDp = $booking->payments()
                ->where('type', 'dp')
                ->where('status', 'verified')
                ->where('id', '!=', $payment->id)
                ->exists();

            if ($hasOtherVerifiedDp) {
                return back()->withErrors(['error' => 'DP untuk pesanan ini sudah pernah diverifikasi.']);
            }
        }

        DB::transaction(function () use ($payment, $booking) {
            $payment->update(['status' => 'verified']);

            if ($payment->type === 'dp') {
                // Pembayaran DP disetujui, jadwal dikonfirmasi tapi belum keluar kode 4 digit
                $booking->update([
                    'status' => 'confirmed',
                    'payment_status' => 'dp_paid',
                ]);

                return;
            }

            // Jika pembayaran tipe FULL atau PELUNASAN, generate kode 4 digit
            $code = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);

            $booking->update([
                'status' => 'confirmed',
                'completion_code' => $code,
                'payment_status' => 'fully_paid',
            ]);
        });

        if ($payment->type === 'dp') {
            return back()->with('success', 'Pembayaran DP berhasil diverifikasi. Klien perlu melunasi sisa tagihan untuk mendapatkan kode penyelesaian.');
        }

        return back()->with('success', 'Pembayaran lunas berhasil diverifikasi. Kode 4 digit telah dirilis ke Klien.');
    }

    public function reject(Request $request, Payment $payment)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses terbatas untuk admin.');
        }

        $validated = $request->validate([
            'admin_notes' => ['required', 'string', 'max:255'],
        ]);

        // Hapus file fisik bukti transfer yang ditolak
        if ($payment->proof_image && Storage::exists($payment->proof_image)) {
            Storage::delete($payment->proof_image);
        }

        $payment->update([
            'status' => 'rejected',
            'admin_notes' => $validated['admin_notes'],
        ]);

        $booking = $payment->booking;

        // Cek apakah klien sebelumnya sudah pernah membayar DP yang valid
        $hasVerifiedDp = $booking->payments()->where('type', 'dp')->where('status', 'verified')->exists();

        if ($hasVerifiedDp) {
            $booking->update([
                'payment_status' => 'dp_paid',
                'status' => 'confirmed',
            ]);
        } else {
            $booking->update([
                'payment_status' => 'unpaid',
                'status' => 'waiting_payment',
            ]);
        }

        return back()->with('success', 'Pembayaran ditolak dan alasan berhasil dicatat.');
    }
}
