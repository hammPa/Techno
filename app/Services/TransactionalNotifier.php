<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\MuaProfile;
use App\Models\Payment;
use App\Models\Payout;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\TransactionalEmail;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Mengirim notifikasi email transaksional secara sinkron.
 *
 * Tidak memakai queue/worker maupun scheduler. Kegagalan SMTP ditangkap dan
 * dicatat ke log agar aksi utama (booking, pembayaran, payout) tetap berhasil.
 */
class TransactionalNotifier
{
    private function send(User $user, TransactionalEmail $mail): void
    {
        if (! $user->email) {
            return;
        }

        try {
            // notifyNow memaksa pengiriman sinkron meskipun driver queue berubah.
            $user->notifyNow($mail, ['mail']);
        } catch (Throwable $e) {
            Log::error('Gagal mengirim email transaksional TemuMUA.', [
                'user_id' => $user->id,
                'email' => $user->email,
                'subject' => $mail->subject,
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function notifyAdmins(TransactionalEmail $mail): void
    {
        User::where('role', 'admin')->get()->each(
            fn (User $admin) => $this->send($admin, $mail)
        );
    }

    private function bookingCode(Booking $booking): string
    {
        return '#GM-' . str_pad((string) $booking->id, 5, '0', STR_PAD_LEFT);
    }

    private function rupiah(float|int|string|null $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }

    private function bookingDate(Booking $booking): string
    {
        return $booking->booking_date?->translatedFormat('l, d F Y') ?? '-';
    }

    private function bookingTime(Booking $booking): string
    {
        return date('H:i', strtotime((string) $booking->booking_time)) . ' WIB';
    }

    private function deadline(?CarbonInterface $deadline): string
    {
        return $deadline
            ? $deadline->translatedFormat('d F Y, H:i') . ' WIB'
            : '-';
    }

    private function clientName(Booking $booking): string
    {
        return $booking->client?->name ?? 'Klien';
    }

    private function muaName(Booking $booking): string
    {
        return $booking->mua?->name ?? 'MUA';
    }

    public function bookingSubmitted(Booking $booking): void
    {
        $booking->loadMissing(['client', 'mua', 'service']);

        if (! $booking->mua) {
            return;
        }

        $code = $this->bookingCode($booking);

        $this->send($booking->mua, new TransactionalEmail(
            subject: "Pesanan baru {$code} menunggu konfirmasi",
            heading: 'Pesanan baru masuk',
            lines: [
                "Ada pengajuan reservasi baru dari {$this->clientName($booking)} yang menunggu konfirmasi Anda.",
                'Silakan terima atau tolak pesanan ini melalui dashboard MUA agar klien segera mengetahui statusnya.',
            ],
            details: [
                'Kode pesanan' => $code,
                'Layanan' => $booking->service?->title ?? '-',
                'Klien' => $this->clientName($booking),
                'Tanggal' => $this->bookingDate($booking),
                'Jam' => $this->bookingTime($booking),
                'Lokasi' => $booking->location_address,
                'Total' => $this->rupiah($booking->total_price),
            ],
            actionText: 'Lihat detail pesanan',
            actionUrl: route('bookings.show', $booking),
        ));
    }

    public function bookingAccepted(Booking $booking): void
    {
        $booking->loadMissing(['client', 'mua', 'service']);

        if (! $booking->client) {
            return;
        }

        $code = $this->bookingCode($booking);
        $deadline = $this->deadline($booking->payment_deadline);
        $dpAmount = round((float) $booking->total_price * 0.5, 2);
        $bankAccounts = Setting::getJson('bank_accounts', config('settings.bank_accounts')) ?? [];

        $details = [
            'Kode pesanan' => $code,
            'Layanan' => $booking->service?->title ?? '-',
            'MUA' => $this->muaName($booking),
            'Tanggal' => $this->bookingDate($booking),
            'Jam' => $this->bookingTime($booking),
            'Total tagihan' => $this->rupiah($booking->total_price),
            'DP 50%' => $this->rupiah($dpAmount),
            'Batas pembayaran' => $deadline,
        ];

        foreach ($bankAccounts as $index => $account) {
            if (! is_array($account)) {
                continue;
            }

            $line = trim(
                ($account['bank'] ?? '') . ' ' .
                ($account['account'] ?? '') . ' a.n. ' .
                ($account['holder'] ?? '')
            );

            if ($line !== '') {
                $details['Rekening tujuan ' . ($index + 1)] = $line;
            }
        }

        $this->send($booking->client, new TransactionalEmail(
            subject: "Pesanan {$code}: selesaikan pembayaran",
            heading: 'Pesanan Anda diterima MUA',
            lines: [
                "MUA {$this->muaName($booking)} telah menerima pengajuan reservasi Anda. Silakan lakukan pembayaran agar jadwal Anda terkonfirmasi.",
                'Anda dapat membayar DP 50% sebesar ' . $this->rupiah($dpAmount)
                    . ' atau melunasi penuh sebesar ' . $this->rupiah($booking->total_price) . '.',
                "Batas waktu pembayaran: {$deadline}.",
                'Unggah bukti transfer melalui halaman detail pesanan agar dapat diverifikasi oleh admin.',
            ],
            details: $details,
            actionText: 'Lihat detail & bayar',
            actionUrl: route('bookings.show', $booking),
        ));
    }

    public function bookingCancelled(Booking $booking, User $actor, ?string $reason = null): void
    {
        $booking->loadMissing(['client', 'mua', 'service']);

        $isClient = $actor->id === $booking->client_id;
        $recipient = $isClient ? $booking->mua : $booking->client;

        if (! $recipient) {
            return;
        }

        $code = $this->bookingCode($booking);
        $actorRole = $isClient ? 'Klien' : 'MUA';
        $reason = $reason !== null ? trim($reason) : '';

        $lines = [
            "Pesanan {$code} telah dibatalkan oleh {$actorRole} ({$actor->name}).",
        ];

        if ($reason !== '') {
            $lines[] = "Alasan pembatalan: {$reason}.";
        }

        $lines[] = 'Anda dapat memilih jadwal lain kapan saja melalui katalog TemuMUA.';

        $details = [
            'Kode pesanan' => $code,
            'Layanan' => $booking->service?->title ?? '-',
            'Tanggal' => $this->bookingDate($booking),
            'Jam' => $this->bookingTime($booking),
            'Dibatalkan oleh' => "{$actorRole} ({$actor->name})",
        ];

        if ($reason !== '') {
            $details['Alasan'] = $reason;
        }

        $this->send($recipient, new TransactionalEmail(
            subject: "Pesanan {$code} dibatalkan",
            heading: 'Pesanan dibatalkan',
            lines: $lines,
            details: $details,
            actionText: 'Lihat detail pesanan',
            actionUrl: route('bookings.show', $booking),
        ));
    }

    public function paymentProofSubmitted(Payment $payment): void
    {
        $payment->loadMissing(['booking.client', 'booking.mua', 'booking.service']);

        $booking = $payment->booking;

        if (! $booking) {
            return;
        }

        $code = $this->bookingCode($booking);
        $typeLabel = $payment->type === 'dp'
            ? 'DP 50%'
            : ($booking->payment_status === 'dp_paid' ? 'Pelunasan' : 'Pembayaran lunas');

        $this->notifyAdmins(new TransactionalEmail(
            subject: "Bukti pembayaran baru {$code} menunggu verifikasi",
            heading: 'Bukti pembayaran menunggu verifikasi',
            lines: [
                "Klien {$this->clientName($booking)} telah mengunggah bukti pembayaran untuk pesanan {$code}.",
                'Silakan periksa kecocokan nominal dan bukti transfer sebelum memverifikasi atau menolak pembayaran.',
            ],
            details: [
                'Kode pesanan' => $code,
                'Klien' => $this->clientName($booking),
                'MUA' => $this->muaName($booking),
                'Layanan' => $booking->service?->title ?? '-',
                'Jenis pembayaran' => $typeLabel,
                'Nominal' => $this->rupiah($payment->amount),
                'Bank pengirim' => $payment->bank_name,
                'Nama pengirim' => $payment->sender_name,
            ],
            actionText: 'Buka verifikasi pembayaran',
            actionUrl: route('dashboard', ['tab' => 'payments']),
        ));
    }

    public function paymentVerified(Payment $payment): void
    {
        $payment->loadMissing(['booking.client', 'booking.mua', 'booking.service']);

        $booking = $payment->booking;

        if (! $booking || ! $booking->client) {
            return;
        }

        $code = $this->bookingCode($booking);

        if ($payment->type === 'dp') {
            $remaining = $booking->remainingAmount();
            $deadline = $this->deadline($booking->payment_deadline);

            $this->send($booking->client, new TransactionalEmail(
                subject: "Pembayaran DP {$code} terverifikasi",
                heading: 'Pembayaran DP terverifikasi',
                lines: [
                    'Pembayaran DP sebesar ' . $this->rupiah($payment->amount)
                        . ' telah diverifikasi. Jadwal rias Anda kini terkonfirmasi.',
                    'Sisa tagihan sebesar ' . $this->rupiah($remaining)
                        . " perlu dilunasi sebelum {$deadline}.",
                    'Kode penyelesaian 4 digit akan tersedia setelah pelunasan diverifikasi oleh admin.',
                ],
                details: [
                    'Kode pesanan' => $code,
                    'Layanan' => $booking->service?->title ?? '-',
                    'MUA' => $this->muaName($booking),
                    'Tanggal' => $this->bookingDate($booking),
                    'Jam' => $this->bookingTime($booking),
                    'Jumlah dibayar' => $this->rupiah($payment->amount),
                    'Sisa tagihan' => $this->rupiah($remaining),
                    'Batas pelunasan' => $deadline,
                ],
                actionText: 'Lihat detail pesanan',
                actionUrl: route('bookings.show', $booking),
            ));

            return;
        }

        $this->send($booking->client, new TransactionalEmail(
            subject: "Pembayaran {$code} lunas dan terverifikasi",
            heading: 'Pembayaran lunas',
            lines: [
                'Pembayaran sebesar ' . $this->rupiah($payment->amount)
                    . ' telah diverifikasi. Pesanan Anda sudah lunas.',
                'Kode penyelesaian 4 digit telah tersedia di halaman detail pesanan. Berikan kode tersebut kepada MUA saat layanan selesai.',
            ],
            details: [
                'Kode pesanan' => $code,
                'Layanan' => $booking->service?->title ?? '-',
                'MUA' => $this->muaName($booking),
                'Tanggal' => $this->bookingDate($booking),
                'Jam' => $this->bookingTime($booking),
                'Jumlah dibayar' => $this->rupiah($payment->amount),
                'Status pembayaran' => 'Lunas',
            ],
            actionText: 'Lihat detail pesanan',
            actionUrl: route('bookings.show', $booking),
        ));
    }

    public function paymentRejected(Payment $payment, bool $bookingInactive = false): void
    {
        $payment->loadMissing(['booking.client', 'booking.mua', 'booking.service']);

        $booking = $payment->booking;

        if (! $booking || ! $booking->client) {
            return;
        }

        $code = $this->bookingCode($booking);
        $reason = trim((string) ($payment->admin_notes ?? '')) ?: '-';
        $deadline = $this->deadline($booking->payment_deadline);

        $lines = [
            'Pembayaran sebesar ' . $this->rupiah($payment->amount)
                . " untuk pesanan {$code} ditolak oleh admin.",
            "Alasan penolakan: {$reason}.",
        ];

        if ($bookingInactive) {
            $lines[] = 'Status pesanan sudah tidak aktif sehingga tidak ada batas waktu pembayaran baru. Silakan hubungi admin bila ada pertanyaan.';
        } elseif ($booking->status === 'confirmed' && $booking->payment_status === 'dp_paid' && $booking->remainingAmount() > 0) {
            $lines[] = "Silakan unggah ulang bukti pelunasan sebelum {$deadline}.";
        } else {
            $lines[] = "Anda mendapat batas waktu baru hingga {$deadline} untuk mengunggah bukti transfer yang benar.";
        }

        $details = [
            'Kode pesanan' => $code,
            'Layanan' => $booking->service?->title ?? '-',
            'Nominal' => $this->rupiah($payment->amount),
            'Alasan penolakan' => $reason,
        ];

        if (! $bookingInactive) {
            $details['Batas unggah ulang'] = $deadline;
        }

        $this->send($booking->client, new TransactionalEmail(
            subject: "Pembayaran {$code} ditolak",
            heading: 'Bukti pembayaran ditolak',
            lines: $lines,
            details: $details,
            actionText: 'Lihat detail pesanan',
            actionUrl: route('bookings.show', $booking),
        ));
    }

    public function bookingCompleted(Booking $booking): void
    {
        $booking->loadMissing(['client', 'mua', 'service']);

        $code = $this->bookingCode($booking);

        if ($booking->mua) {
            $commission = rtrim(rtrim(number_format((float) $booking->commission_rate, 2, ',', '.'), '0'), ',');

            $this->send($booking->mua, new TransactionalEmail(
                subject: "Pekerjaan {$code} selesai",
                heading: 'Pesanan selesai',
                lines: [
                    "Pekerjaan untuk pesanan {$code} telah dikonfirmasi selesai dengan kode penyelesaian.",
                    'Pendapatan bersih sebesar ' . $this->rupiah($booking->mua_earning)
                        . " (setelah komisi platform {$commission}%) telah masuk ke saldo MUA Anda.",
                    'Anda dapat mengajukan penarikan saldo melalui dashboard MUA.',
                ],
                details: [
                    'Kode pesanan' => $code,
                    'Layanan' => $booking->service?->title ?? '-',
                    'Klien' => $this->clientName($booking),
                    'Tanggal' => $this->bookingDate($booking),
                    'Total transaksi' => $this->rupiah($booking->total_price),
                    'Komisi platform' => $commission . '%',
                    'Pendapatan bersih' => $this->rupiah($booking->mua_earning),
                ],
                actionText: 'Lihat detail pesanan',
                actionUrl: route('bookings.show', $booking),
            ));
        }

        if ($booking->client) {
            $this->send($booking->client, new TransactionalEmail(
                subject: "Pesanan {$code} selesai",
                heading: 'Layanan selesai',
                lines: [
                    "Layanan makeup untuk pesanan {$code} telah selesai. Terima kasih telah menggunakan TemuMUA.",
                    'Semoga tampilan Anda memuaskan! Anda dapat memberikan ulasan untuk MUA melalui halaman detail pesanan.',
                ],
                details: [
                    'Kode pesanan' => $code,
                    'Layanan' => $booking->service?->title ?? '-',
                    'MUA' => $this->muaName($booking),
                    'Tanggal' => $this->bookingDate($booking),
                    'Jam' => $this->bookingTime($booking),
                ],
                actionText: 'Lihat detail & beri ulasan',
                actionUrl: route('bookings.show', $booking),
            ));
        }
    }

    public function payoutSubmitted(Payout $payout): void
    {
        $payout->loadMissing('user');

        $mua = $payout->user;

        if (! $mua) {
            return;
        }

        $this->notifyAdmins(new TransactionalEmail(
            subject: 'Permintaan penarikan saldo baru',
            heading: 'Permintaan penarikan saldo',
            lines: [
                "MUA {$mua->name} mengajukan penarikan saldo sebesar " . $this->rupiah($payout->amount) . '.',
                'Silakan proses transfer dan unggah bukti transfer melalui panel admin.',
            ],
            details: [
                'MUA' => $mua->name,
                'Email MUA' => $mua->email,
                'Nominal' => $this->rupiah($payout->amount),
                'Bank' => $payout->bank_name,
                'Nomor rekening' => $payout->account_number,
                'Nama pemilik' => $payout->account_holder,
            ],
            actionText: 'Buka penarikan saldo',
            actionUrl: route('dashboard', ['tab' => 'payouts']),
        ));
    }

    public function payoutApproved(Payout $payout): void
    {
        $payout->loadMissing('user');

        if (! $payout->user) {
            return;
        }

        $this->send($payout->user, new TransactionalEmail(
            subject: 'Penarikan saldo ' . $this->rupiah($payout->amount) . ' disetujui',
            heading: 'Penarikan saldo disetujui',
            lines: [
                'Permintaan penarikan saldo sebesar ' . $this->rupiah($payout->amount)
                    . ' telah disetujui dan ditransfer ke rekening Anda.',
                'Bukti transfer dapat dilihat melalui dashboard MUA.',
            ],
            details: [
                'Nominal' => $this->rupiah($payout->amount),
                'Bank' => $payout->bank_name,
                'Nomor rekening' => $payout->account_number,
                'Nama pemilik' => $payout->account_holder,
                'Status' => 'Selesai',
            ],
            actionText: 'Buka dashboard MUA',
            actionUrl: route('dashboard') . '#saldo',
        ));
    }

    public function payoutRejected(Payout $payout): void
    {
        $payout->loadMissing('user');

        if (! $payout->user) {
            return;
        }

        $reason = trim((string) ($payout->admin_notes ?? '')) ?: '-';

        $this->send($payout->user, new TransactionalEmail(
            subject: 'Penarikan saldo ' . $this->rupiah($payout->amount) . ' ditolak',
            heading: 'Penarikan saldo ditolak',
            lines: [
                'Permintaan penarikan saldo sebesar ' . $this->rupiah($payout->amount) . ' ditolak oleh admin.',
                "Alasan penolakan: {$reason}.",
                'Saldo Anda tidak berkurang dan tetap dapat diajukan kembali setelah diperbaiki.',
            ],
            details: [
                'Nominal' => $this->rupiah($payout->amount),
                'Bank' => $payout->bank_name,
                'Nomor rekening' => $payout->account_number,
                'Alasan penolakan' => $reason,
            ],
            actionText: 'Buka dashboard MUA',
            actionUrl: route('dashboard') . '#saldo',
        ));
    }

    public function muaVerificationResult(MuaProfile $profile, bool $approved): void
    {
        $profile->loadMissing('user');

        if (! $profile->user) {
            return;
        }

        $details = [
            'Nama studio' => $profile->studio_name ?: '-',
            'Kota' => $profile->city ?: '-',
            'Status verifikasi' => $approved ? 'Terverifikasi' : 'Ditolak',
        ];

        if ($approved) {
            $this->send($profile->user, new TransactionalEmail(
                subject: 'Verifikasi identitas Anda disetujui',
                heading: 'Akun MUA terverifikasi',
                lines: [
                    'Selamat! Verifikasi identitas Anda telah disetujui oleh admin.',
                    'Profil dan layanan Anda kini tampil di katalog TemuMUA dan dapat menerima reservasi dari klien.',
                ],
                details: $details,
                actionText: 'Buka dashboard MUA',
                actionUrl: route('dashboard'),
            ));

            return;
        }

        $reason = trim((string) ($profile->rejection_reason ?? '')) ?: '-';
        $details['Alasan penolakan'] = $reason;

        $this->send($profile->user, new TransactionalEmail(
            subject: 'Verifikasi identitas ditolak',
            heading: 'Verifikasi identitas belum disetujui',
            lines: [
                'Verifikasi identitas Anda belum dapat disetujui oleh admin.',
                "Alasan penolakan: {$reason}.",
                'Silakan unggah ulang foto identitas yang jelas melalui dashboard MUA untuk ditinjau kembali.',
            ],
            details: $details,
            actionText: 'Buka dashboard MUA',
            actionUrl: route('dashboard'),
        ));
    }
}
