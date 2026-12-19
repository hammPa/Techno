<?php

namespace App\Services;

use App\Models\Booking;
use Carbon\Carbon;

class PaymentDeadline
{
    /**
     * Deadline pembayaran awal setelah MUA menerima pengajuan.
     */
    public function initial(Booking $booking): Carbon
    {
        return $this->fromHours($booking, (int) config('payment.initial_deadline_hours', 2));
    }

    /**
     * Deadline baru setelah bukti pembayaran ditolak admin.
     */
    public function reupload(Booking $booking): Carbon
    {
        return $this->fromHours($booking, (int) config('payment.reupload_deadline_hours', 2));
    }

    /**
     * Deadline pelunasan setelah DP terverifikasi.
     */
    public function remaining(Booking $booking): Carbon
    {
        return $this->fromHours($booking, (int) config('payment.remaining_deadline_hours', 24));
    }

    /**
     * Hitung deadline dari sekarang, tetapi jangan melewati waktu mulai acara.
     */
    private function fromHours(Booking $booking, int $hours): Carbon
    {
        $deadline = now()->addHours(max(1, $hours));

        if ($booking->booking_date) {
            $eventStart = $booking->booking_date->copy()
                ->setTimeFromTimeString((string) $booking->booking_time);

            if ($eventStart->isFuture() && $deadline->gt($eventStart)) {
                $deadline = $eventStart->copy();
            }
        }

        // Jangan pernah memberi deadline yang sudah lewat.
        return $deadline->isPast() ? now()->addHour() : $deadline;
    }
}
