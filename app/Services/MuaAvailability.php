<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class MuaAvailability
{
    /**
     * Jarak antar pilihan jam mulai (menit).
     */
    public const SLOT_STEP_MINUTES = 30;

    /**
     * Jam operasional MUA pada tanggal tertentu.
     * Mengikuti fallback yang sama dengan BookingController@store:
     * jika MUA belum mengatur jadwal, default buka 08:00-17:00 kecuali Minggu.
     *
     * @return array{is_open: bool, start_time: string, end_time: string}
     */
    public function scheduleFor(User $mua, CarbonInterface $date): array
    {
        $dayOfWeek = (int) $date->dayOfWeek;

        $schedule = $mua->relationLoaded('schedules')
            ? $mua->schedules->firstWhere('day_of_week', $dayOfWeek)
            : $mua->schedules()->where('day_of_week', $dayOfWeek)->first();

        $isOpen = $schedule ? (bool) $schedule->is_active : ($dayOfWeek !== 0);

        return [
            'is_open' => $isOpen,
            'start_time' => $schedule ? Carbon::parse($schedule->start_time)->format('H:i') : '08:00',
            'end_time' => $schedule ? Carbon::parse($schedule->end_time)->format('H:i') : '17:00',
        ];
    }

    /**
     * Interval sibuk (mulai & selesai) dari booking aktif pada tanggal tertentu.
     *
     * Booking waiting_payment yang belum dibayar dan sudah melewati
     * payment_deadline dianggap tidak aktif agar slot langsung tersedia
     * walaupun command auto-cancel belum berjalan.
     *
     * @return array<int, array{start: Carbon, end: Carbon}>
     */
    public function busyIntervals(User $mua, CarbonInterface $date, bool $lock = false): array
    {
        $dateString = $date->toDateString();

        $query = Booking::query()
            ->with('service:id,duration_minutes')
            ->where('mua_id', $mua->id)
            ->whereDate('booking_date', $dateString)
            ->whereIn('status', ['pending', 'waiting_payment', 'confirmed']);

        if ($lock) {
            $query->lockForUpdate();
        }

        $intervals = [];

        foreach ($query->get() as $booking) {
            if ($this->isExpiredUnpaid($booking)) {
                continue;
            }

            $start = Carbon::parse(
                $dateString . ' ' . Carbon::parse($booking->booking_time)->format('H:i')
            );
            // Gunakan snapshot durasi saat booking dibuat agar perubahan durasi
            // paket tidak menggeser slot booking yang sudah ada.
            $duration = max(1, (int) ($booking->duration_minutes ?? $booking->service?->duration_minutes ?? 120));

            $intervals[] = [
                'start' => $start,
                'end' => $start->copy()->addMinutes($duration),
            ];
        }

        usort($intervals, fn ($a, $b) => $a['start']->timestamp <=> $b['start']->timestamp);

        // Gabungkan interval yang beririsan/bersambung agar mudah dibandingkan.
        $merged = [];
        foreach ($intervals as $interval) {
            $lastIndex = count($merged) - 1;

            if ($lastIndex >= 0 && $interval['start']->lte($merged[$lastIndex]['end'])) {
                if ($interval['end']->gt($merged[$lastIndex]['end'])) {
                    $merged[$lastIndex]['end'] = $interval['end'];
                }

                continue;
            }

            $merged[] = $interval;
        }

        return $merged;
    }

    /**
     * Apakah booking waiting_payment sudah kedaluwarsa dan belum dibayar?
     */
    public function isExpiredUnpaid(Booking $booking): bool
    {
        return $booking->isPaymentWindowExpired();
    }

    /**
     * Data ketersediaan satu tanggal untuk satu paket layanan.
     *
     * @return array<string, mixed>
     */
    public function forDate(User $mua, Service $service, CarbonInterface|string $date): array
    {
        $day = ($date instanceof CarbonInterface ? $date->copy() : Carbon::parse($date))->startOfDay();

        $schedule = $this->scheduleFor($mua, $day);
        $duration = max(1, (int) $service->duration_minutes);

        $result = [
            'date' => $day->toDateString(),
            'day_label' => $day->translatedFormat('l'),
            'is_open' => $schedule['is_open'],
            'open_time' => $schedule['start_time'],
            'close_time' => $schedule['end_time'],
            'service_id' => $service->id,
            'service_title' => $service->title,
            'duration_minutes' => $duration,
            'slots' => [],
            'busy' => [],
            'message' => null,
        ];

        if (! $schedule['is_open']) {
            $result['message'] = 'MUA libur pada hari ini. Silakan pilih tanggal lain.';

            return $result;
        }

        $busy = $this->busyIntervals($mua, $day);
        $result['busy'] = array_map(fn ($interval) => [
            'start' => $interval['start']->format('H:i'),
            'end' => $interval['end']->format('H:i'),
        ], $busy);

        $open = Carbon::parse($day->toDateString() . ' ' . $schedule['start_time']);
        $close = Carbon::parse($day->toDateString() . ' ' . $schedule['end_time']);
        $now = now();
        $hasPastSlot = false;

        $slots = [];
        for (
            $start = $open->copy();
            $start->copy()->addMinutes($duration)->lte($close);
            $start->addMinutes(self::SLOT_STEP_MINUTES)
        ) {
            $end = $start->copy()->addMinutes($duration);

            // Slot hari ini yang jam mulainya sudah lewat tidak boleh dipesan.
            if ($start->lessThanOrEqualTo($now)) {
                $hasPastSlot = true;
                $slots[] = [
                    'time' => $start->format('H:i'),
                    'end_time' => $end->format('H:i'),
                    'available' => false,
                    'reason' => 'past',
                ];

                continue;
            }

            $conflict = null;

            foreach ($busy as $interval) {
                if ($start->lt($interval['end']) && $end->gt($interval['start'])) {
                    $conflict = $interval;
                    break;
                }
            }

            $slots[] = [
                'time' => $start->format('H:i'),
                'end_time' => $end->format('H:i'),
                'available' => $conflict === null,
                'reason' => $conflict === null ? null : 'booked',
            ];
        }

        $result['slots'] = $slots;

        if ($slots === []) {
            $result['message'] = 'Durasi paket melebihi jam operasional MUA pada hari ini.';
        } elseif (! collect($slots)->contains('available', true)) {
            $result['message'] = $hasPastSlot
                ? 'Tidak ada slot tersisa untuk tanggal ini karena waktunya sudah lewat atau sudah terisi. Silakan pilih tanggal lain.'
                : 'Semua slot pada tanggal ini sudah terisi. Silakan pilih tanggal lain.';
        }

        return $result;
    }

    /**
     * Cari interval yang bentrok dengan slot yang diminta.
     *
     * @return array{start: Carbon, end: Carbon}|null
     */
    public function findConflict(
        User $mua,
        CarbonInterface|string $date,
        string $time,
        int $durationMinutes,
        bool $lock = false
    ): ?array {
        $day = ($date instanceof CarbonInterface ? $date->copy() : Carbon::parse($date))->startOfDay();
        $start = Carbon::parse($day->toDateString() . ' ' . $time);
        $end = $start->copy()->addMinutes(max(1, $durationMinutes));

        foreach ($this->busyIntervals($mua, $day, $lock) as $interval) {
            if ($start->lt($interval['end']) && $end->gt($interval['start'])) {
                return $interval;
            }
        }

        return null;
    }
}
