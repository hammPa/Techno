<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use App\Services\MuaAvailability;
use App\Services\PaymentDeadline;
use App\Services\TransactionalNotifier;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Review;
use App\Models\Setting;


class BookingController extends Controller
{
    public function __construct(private TransactionalNotifier $notifier)
    {
    }

    /**
     * Menyimpan pengajuan booking baru dari akun Klien.
     */
    public function store(Request $request, MuaAvailability $availability)
    {
        if (auth()->user()->role !== 'client') {
            return back()->withErrors(['booking' => 'Hanya akun klien yang dapat mengajukan reservasi.']);
        }

        $validated = $request->validate([
            'mua_id' => ['required', 'exists:users,id'],
            'service_id' => ['required', 'exists:services,id'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'booking_time' => ['required', 'date_format:H:i'],
            'location_address' => ['required', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        // 1. Ambil data MUA beserta jadwalnya
        $mua = User::with(['schedules', 'muaProfile'])->findOrFail($validated['mua_id']);

        // Pastikan MUA benar-benar mitra terverifikasi.
        if ($mua->role !== 'mua'
            || ! $mua->email_verified_at
            || optional($mua->muaProfile)->verification_status !== 'verified') {
            return back()->withInput()->withErrors([
                'mua_id' => 'MUA ini belum lolos verifikasi sehingga belum dapat menerima reservasi.',
            ]);
        }

        // Pastikan paket yang dipilih benar-benar milik MUA tersebut.
        $service = Service::where('id', $validated['service_id'])
            ->where('user_id', $mua->id)
            ->first();

        if (! $service) {
            return back()->withInput()->withErrors([
                'service_id' => 'Paket rias yang dipilih tidak tersedia untuk MUA ini.',
            ]);
        }

        // 2. Tentukan hari dalam angka (0 = Minggu, 1 = Senin, ... 6 = Sabtu)
        $bookingDate = Carbon::parse($validated['booking_date']);
        $dayOfWeek = $bookingDate->dayOfWeek;

        $schedule = $mua->schedules->where('day_of_week', $dayOfWeek)->first();

        // Jika MUA belum setting jadwal sama sekali, default buka 08:00 - 17:00 (kecuali Minggu)
        $isActive = $schedule ? $schedule->is_active : ($dayOfWeek !== 0);
        $startTime = $schedule ? Carbon::parse($schedule->start_time)->format('H:i') : '08:00';
        $endTime = $schedule ? Carbon::parse($schedule->end_time)->format('H:i') : '17:00';

        // Validasi: Apakah hari tersebut MUA beroperasi?
        if (!$isActive) {
            return back()->withInput()->withErrors([
                'booking_date' => 'MUA tidak beroperasi / libur pada hari ' . $bookingDate->translatedFormat('l') . '.'
            ]);
        }

        // Validasi: Apakah jam booking berada dalam rentang jam operasional?
        $requestedTime = Carbon::parse($validated['booking_time'])->format('H:i');
        if ($requestedTime < $startTime || $requestedTime > $endTime) {
            return back()->withInput()->withErrors([
                'booking_time' => "Jam mulai booking harus di antara jam operasional MUA ({$startTime} - {$endTime} WIB)."
            ]);
        }

        // Waktu mulai dan perkiraan selesai pengerjaan rias
        $newStart = Carbon::parse("{$validated['booking_date']} {$validated['booking_time']}");
        $newEnd = (clone $newStart)->addMinutes($service->duration_minutes);

        // Slot hari ini yang jam mulainya sudah lewat tidak boleh dipesan.
        if ($newStart->lessThanOrEqualTo(now())) {
            return back()->withInput()->withErrors([
                'booking_time' => 'Jam mulai yang dipilih sudah lewat. Silakan pilih jam lain yang masih tersedia.',
            ]);
        }

        // ==============================================================
        // VALIDASI BARU: CEK APAKAH RIASAN SELESAI MELEWATI JAM TUTUP MUA
        // ==============================================================
        $closingTime = Carbon::parse("{$validated['booking_date']} {$endTime}");
        if ($newEnd->gt($closingTime)) {
            $estimatedDone = $newEnd->format('H:i');
            return back()->withInput()->withErrors([
                'booking_time' => "Waktu pengerjaan ({$service->duration_minutes} menit) diperkirakan selesai pukul {$estimatedDone} WIB, melewati jam tutup operasional MUA ({$endTime} WIB). Silakan pilih jam mulai yang lebih awal."
            ]);
        }
        // ==============================================================

        // Validasi bentrok + simpan dalam satu transaksi agar dua klien tidak
        // bisa memesan slot yang sama secara bersamaan (race condition).
        $createdBooking = null;
        $conflict = DB::transaction(function () use ($mua, $validated, $bookingDate, $service, $newStart, $newEnd, $availability, &$createdBooking) {
            // Kunci baris MUA untuk menyerialkan pengajuan booking pada MUA yang sama.
            User::whereKey($mua->id)->lockForUpdate()->first();

            // Sumber interval sibuk yang sama dengan kalender ketersediaan,
            // termasuk mengabaikan waiting_payment yang sudah kedaluwarsa.
            $busyIntervals = $availability->busyIntervals($mua, $bookingDate, true);

            foreach ($busyIntervals as $interval) {
                if ($newStart->lt($interval['end']) && $newEnd->gt($interval['start'])) {
                    return [$interval['start']->format('H:i'), $interval['end']->format('H:i')];
                }
            }

            $createdBooking = Booking::create([
                'client_id' => auth()->id(),
                'mua_id' => $mua->id,
                'service_id' => $service->id,
                'duration_minutes' => $service->duration_minutes,
                'booking_date' => $validated['booking_date'],
                'booking_time' => $validated['booking_time'],
                'location_address' => $validated['location_address'],
                'total_price' => $service->price,
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            return null;
        });

        if ($conflict !== null) {
            [$occupiedFrom, $occupiedTo] = $conflict;

            return back()->withInput()->withErrors([
                'booking_time' => "Jadwal bentrok! MUA sudah memiliki agenda pada pukul {$occupiedFrom} - {$occupiedTo} WIB. Silakan pilih jam lain.",
            ]);
        }

        if ($createdBooking) {
            $this->notifier->bookingSubmitted($createdBooking);
        }

        $redirect = redirect()
            ->route('dashboard', ['tab' => 'bookings'])
            ->with('success', 'Reservasi rias berhasil diajukan! Pantau statusnya di tab Reservasi saya.');

        if ($createdBooking) {
            $redirect->with('ga_event', [
                'name' => 'booking_created',
                'params' => [
                    'currency' => 'IDR',
                    'value' => (float) $createdBooking->total_price,
                    'booking_id' => $createdBooking->id,
                    'mua_id' => $createdBooking->mua_id,
                    'service_id' => $createdBooking->service_id,
                ],
            ]);
        }

        return $redirect;
    }

    /**
     * Konfirmasi awal dari MUA untuk menerima reservasi
     */
    public function updateStatus(Request $request, Booking $booking, PaymentDeadline $deadlines)
    {
        if ($booking->mua_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah pesanan ini.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:waiting_payment,cancelled'],
        ]);

        if ($validated['status'] === 'waiting_payment' && $booking->status !== 'pending') {
            return back()->withErrors(['status' => 'Pesanan ini sudah diproses sebelumnya.']);
        }

        if ($validated['status'] === 'cancelled') {
            $unpaidCancellable = in_array($booking->status, ['pending', 'waiting_payment'], true)
                && $booking->payment_status === 'unpaid';

            if (! $unpaidCancellable) {
                return back()->withErrors(['status' => 'Pesanan yang sudah dibayar atau diproses tidak dapat dibatalkan melalui jalur ini.']);
            }
        }

        // Jika MUA menerima pesanan, arahkan status ke waiting_payment agar client bayar
        $updateData = ['status' => $validated['status']];

        if ($validated['status'] === 'waiting_payment') {
            $updateData['payment_deadline'] = $deadlines->initial($booking);
        }

        $booking->update($updateData);

        if ($validated['status'] === 'waiting_payment') {
            $this->notifier->bookingAccepted($booking);
        } elseif ($validated['status'] === 'cancelled') {
            $this->notifier->bookingCancelled($booking, auth()->user());
        }

        return back()->with('success', 'Status pesanan berhasil diperbarui!');
    }
    
    /**
     * Penyelesaian reservasi oleh MUA menggunakan kode 4 digit dari Klien
     */
    public function completeWithCode(Request $request, Booking $booking)
    {
        if ($booking->mua_id !== auth()->id()) {
            abort(403, 'Akses tidak sah.');
        }

        if ($booking->status !== 'confirmed') {
            return back()->withErrors(['code' => 'Pesanan belum dalam status siap diselesaikan.']);
        }

        // Cegah jika klien belum melunasi sisa pembayaran
        if ($booking->payment_status !== 'fully_paid') {
            return back()->withErrors(['code' => 'Pesanan belum lunas. Klien harus menyelesaikan sisa pelunasan di aplikasi terlebih dahulu.']);
        }

        $request->validate([
            'completion_code' => ['required', 'digits:4'],
        ]);

        if ($request->completion_code !== $booking->completion_code) {
            return back()->withErrors(['completion_code' => 'Kode verifikasi salah. Minta 4 digit kode yang valid dari klien Anda.']);
        }

        $commissionRate = (float) config('commission.default_rate', 5);
        $totalPrice = (float) $booking->total_price;
        $platformFee = round($totalPrice * $commissionRate / 100, 2);
        $muaEarning = round($totalPrice - $platformFee, 2);

        $completed = DB::transaction(function () use ($booking, $commissionRate, $platformFee, $muaEarning) {
            $locked = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== 'confirmed' || $locked->payment_status !== 'fully_paid') {
                return false;
            }

            $locked->update([
                'status' => 'completed',
                'payment_status' => 'released_to_mua',
                'commission_rate' => $commissionRate,
                'platform_fee' => $platformFee,
                'mua_earning' => $muaEarning,
                'completed_at' => now(),
            ]);

            return true;
        });

        if ($completed) {
            $this->notifier->bookingCompleted($booking->fresh(['client', 'mua', 'service']));
        }

        $redirect = back()->with('success', 'Pekerjaan selesai terverifikasi! Pendapatan bersih Rp '
            .number_format($muaEarning, 0, ',', '.').' (setelah komisi platform '
            .rtrim(rtrim(number_format($commissionRate, 2, ',', '.'), '0'), ',')
            .'%) telah masuk ke saldo MUA Anda.');

        if ($completed) {
            $redirect->with('ga_event', [
                'name' => 'booking_completed',
                'params' => [
                    'currency' => 'IDR',
                    'value' => (float) $booking->total_price,
                    'booking_id' => $booking->id,
                ],
            ]);
        }

        return $redirect;
    }

    public function cancel(Request $request, Booking $booking)
    {
        $user = Auth::user();

        // 1. Validasi hak akses: hanya Klien pemesan atau MUA terkait yang boleh membatalkan
        if ($booking->client_id !== $user->id && $booking->mua_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk membatalkan pesanan ini.');
        }

        // 2. Validasi status (Fokus Tahap 1: belum ada uang masuk)
        // Hanya bisa batal jika status masih pending/waiting_payment DAN payment_status unpaid
        $canCancelStage1 = in_array($booking->status, ['pending', 'waiting_payment']) 
            && $booking->payment_status === 'unpaid';

        if (!$canCancelStage1) {
            return back()->with('error', 'Pesanan ini tidak dapat dibatalkan melalui jalur sederhana karena status sudah berjalan atau pembayaran sedang diproses.');
        }

        // 3. Validasi input alasan
        $request->validate([
            'cancellation_reason' => 'required|string|max:500',
        ]);

        // 4. Update data booking
        $booking->update([
            'status' => 'cancelled',
            'cancellation_reason' => $request->cancellation_reason,
            'cancelled_by' => $user->id,
            'cancelled_at' => now(),
        ]);

        $this->notifier->bookingCancelled($booking, $user, $request->cancellation_reason);

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function storeReview(Request $request, Booking $booking)
    {
        $user = Auth::user();

        // 1. Validasi kepemilikan booking
        if ($booking->client_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk mengulas pesanan ini.');
        }

        // 2. Booking harus berstatus completed
        if ($booking->status !== 'completed') {
            return back()->with('error', 'Ulasan hanya dapat diberikan setelah layanan berstatus selesai.');
        }

        // 3. Pastikan belum pernah di-review
        if ($booking->review()->exists()) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk pesanan ini.');
        }

        // 4. Validasi input
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // 5. Simpan review
        Review::create([
            'booking_id' => $booking->id,
            'client_id' => $user->id,
            'mua_id' => $booking->mua_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Terima kasih! Ulasan Anda berhasil disimpan.')
            ->with('ga_event', [
                'name' => 'review_submitted',
                'params' => [
                    'rating' => (int) $request->rating,
                    'booking_id' => $booking->id,
                    'mua_id' => $booking->mua_id,
                ],
            ]);
    }


    public function show(Booking $booking)
    {
        $user = auth()->user();

        // Validasi otorisasi: hanya pemesan, MUA terkait, atau admin
        if ($booking->client_id !== $user->id && $booking->mua_id !== $user->id && $user->role !== 'admin') {
            abort(403, 'Anda tidak memiliki hak akses ke rincian pesanan ini.');
        }

        $booking->load([
            'service',
            'client',
            'mua.muaProfile',
            'payments',
            'review'
        ]);

        $bankAccounts = Setting::getJson('bank_accounts', config('settings.bank_accounts'));

        return view('dashboard.booking-detail', compact('booking', 'bankAccounts'));
    }
}