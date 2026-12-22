<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Services\PaymentDeadline;
use App\Services\SensitiveFileStorage;
use App\Services\TransactionalNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function __construct(
        private SensitiveFileStorage $files,
        private TransactionalNotifier $notifier,
    ) {
    }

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
            'amount' => 'required|numeric|min:'.(float) config('payment.min_payment_amount', 10000),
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

        $path = $this->files->store($request->file('proof_image'), 'payment_proofs');

        $createdPayment = null;
        $error = DB::transaction(function () use ($booking, $validated, $path, $expectedAmount, &$createdPayment) {
            $lockedBooking = Booking::whereKey($booking->id)->lockForUpdate()->first();

            if (! $lockedBooking || ! $lockedBooking->isPayable()) {
                return $lockedBooking && $lockedBooking->isPaymentWindowExpired()
                    ? 'Batas waktu pembayaran telah lewat. Silakan ajukan booking baru atau pilih jadwal lain.'
                    : 'Pembayaran tidak dapat dilakukan untuk status pesanan ini.';
            }

            if ($lockedBooking->payments()->where('status', 'pending')->exists()) {
                return 'Bukti pembayaran sedang diproses oleh admin. Mohon tunggu verifikasi.';
            }

            $createdPayment = Payment::create([
                'booking_id' => $lockedBooking->id,
                'user_id' => auth()->id(),
                'type' => $validated['type'],
                'amount' => $expectedAmount,
                'bank_name' => $validated['bank_name'],
                'sender_name' => $validated['sender_name'],
                'proof_image' => $path,
                'status' => 'pending',
            ]);

            $lockedBooking->update([
                'payment_status' => 'waiting_verification',
            ]);

            return null;
        });

        if ($error !== null) {
            $this->files->delete($path);

            return back()->withInput()->withErrors(['payment' => $error]);
        }

        if ($createdPayment) {
            $this->notifier->paymentProofSubmitted($createdPayment);
        }

        return back()->with('success', 'Bukti transfer berhasil dikirim. Menunggu verifikasi admin!')
            ->with('ga_event', [
                'name' => 'payment_proof_uploaded',
                'params' => [
                    'currency' => 'IDR',
                    'value' => (float) $createdPayment->amount,
                    'payment_type' => $createdPayment->type,
                    'booking_id' => $createdPayment->booking_id,
                ],
            ]);
    }

    /**
     * Verifikasi bukti pembayaran oleh Admin
     */
    public function verify(Request $request, Payment $payment, PaymentDeadline $deadlines)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses terbatas untuk admin.');
        }

        $error = DB::transaction(function () use ($payment, $deadlines) {
            $lockedPayment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();

            if ($lockedPayment->status !== 'pending') {
                return 'Pembayaran ini sudah diproses sebelumnya.';
            }

            $lockedBooking = Booking::whereKey($lockedPayment->booking_id)->lockForUpdate()->first();

            if (! $lockedBooking || in_array($lockedBooking->status, ['cancelled', 'completed'], true)) {
                return 'Pembayaran tidak dapat diverifikasi karena status pesanan sudah tidak aktif.';
            }

            // Pastikan nominal yang ditransfer benar-benar sesuai tagihan.
            $expectedAmount = $lockedBooking->expectedPaymentAmount($lockedPayment->type);

            if (abs((float) $lockedPayment->amount - $expectedAmount) > 0.01) {
                return 'Nominal pembayaran tidak sesuai tagihan. Tagihan saat ini Rp '
                    .number_format($expectedAmount, 0, ',', '.').', sedangkan bukti transfer Rp '
                    .number_format((float) $lockedPayment->amount, 0, ',', '.').'.';
            }

            if ($lockedPayment->type === 'dp') {
                $hasOtherVerifiedDp = $lockedBooking->payments()
                    ->where('type', 'dp')
                    ->where('status', 'verified')
                    ->where('id', '!=', $lockedPayment->id)
                    ->exists();

                if ($hasOtherVerifiedDp) {
                    return 'DP untuk pesanan ini sudah pernah diverifikasi.';
                }
            }

            $lockedPayment->update(['status' => 'verified']);

            if ($lockedPayment->type === 'dp') {
                // Pembayaran DP disetujui, jadwal dikonfirmasi tapi belum keluar kode 4 digit.
                // Klien mendapat batas waktu baru untuk melunasi sisa tagihan.
                $lockedBooking->update([
                    'status' => 'confirmed',
                    'payment_status' => 'dp_paid',
                    'payment_deadline' => $deadlines->remaining($lockedBooking),
                ]);

                return null;
            }

            // Jika pembayaran tipe FULL atau PELUNASAN, generate kode 4 digit
            $code = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);

            $lockedBooking->update([
                'status' => 'confirmed',
                'completion_code' => $code,
                'payment_status' => 'fully_paid',
                'payment_deadline' => null,
            ]);

            return null;
        });

        if ($error !== null) {
            return back()->withErrors(['error' => $error]);
        }

        $this->notifier->paymentVerified(
            $payment->fresh(['booking.client', 'booking.mua', 'booking.service'])
        );

        $gaEvent = [
            'name' => 'purchase',
            'params' => [
                'transaction_id' => 'GM-' . $payment->booking_id . '-' . $payment->type . '-' . $payment->id,
                'value' => (float) $payment->amount,
                'currency' => 'IDR',
                'payment_type' => $payment->type,
            ],
        ];

        if ($payment->type === 'dp') {
            return back()->with('success', 'Pembayaran DP berhasil diverifikasi. Klien perlu melunasi sisa tagihan untuk mendapatkan kode penyelesaian.')
                ->with('ga_event', $gaEvent);
        }

        return back()->with('success', 'Pembayaran lunas berhasil diverifikasi. Kode 4 digit telah dirilis ke Klien.')
            ->with('ga_event', $gaEvent);
    }

    public function reject(Request $request, Payment $payment, PaymentDeadline $deadlines)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses terbatas untuk admin.');
        }

        if ($payment->status !== 'pending') {
            return back()->withErrors(['error' => 'Pembayaran ini sudah diproses sebelumnya.']);
        }

        $validated = $request->validate([
            'admin_notes' => ['required', 'string', 'max:255'],
        ]);

        $proofToDelete = $payment->proof_image;
        $bookingInactive = false;

        $error = DB::transaction(function () use ($payment, $validated, $deadlines, &$proofToDelete, &$bookingInactive) {
            $lockedPayment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();

            if ($lockedPayment->status !== 'pending') {
                return 'Pembayaran ini sudah diproses sebelumnya.';
            }

            $proofToDelete = $lockedPayment->proof_image;

            $lockedPayment->update([
                'status' => 'rejected',
                'admin_notes' => $validated['admin_notes'],
            ]);

            $lockedBooking = Booking::whereKey($lockedPayment->booking_id)->lockForUpdate()->first();

            if (! $lockedBooking || in_array($lockedBooking->status, ['cancelled', 'completed'], true)) {
                $bookingInactive = true;

                return null;
            }

            // Cek apakah klien sebelumnya sudah pernah membayar DP yang valid
            $hasVerifiedDp = $lockedBooking->payments()->where('type', 'dp')->where('status', 'verified')->exists();

            if ($hasVerifiedDp) {
                $lockedBooking->update([
                    'payment_status' => 'dp_paid',
                    'status' => 'confirmed',
                    'payment_deadline' => $deadlines->remaining($lockedBooking),
                ]);
            } else {
                // Beri waktu baru untuk mengunggah ulang bukti transfer.
                $lockedBooking->update([
                    'payment_status' => 'unpaid',
                    'status' => 'waiting_payment',
                    'payment_deadline' => $deadlines->reupload($lockedBooking),
                ]);
            }

            return null;
        });

        if ($error !== null) {
            return back()->withErrors(['error' => $error]);
        }

        // Hapus file fisik bukti transfer yang ditolak setelah perubahan database tersimpan.
        if ($proofToDelete) {
            $this->files->delete($proofToDelete);
        }

        $this->notifier->paymentRejected(
            $payment->fresh(['booking.client', 'booking.mua', 'booking.service']),
            $bookingInactive
        );

        if ($bookingInactive) {
            return back()->with('success', 'Pembayaran ditolak. Status booking tidak diubah karena pesanan sudah tidak aktif.');
        }

        return back()->with('success', 'Pembayaran ditolak dan alasan berhasil dicatat. Klien mendapat batas waktu baru untuk mengunggah bukti.');
    }
}
