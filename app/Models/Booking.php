<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'mua_id',
        'service_id',
        'duration_minutes',
        'booking_date',
        'booking_time',
        'location_address',
        'total_price',
        'status',
        'completion_code',
        'payment_status',
        'payment_deadline',
        'commission_rate',
        'platform_fee',
        'mua_earning',
        'completed_at',
        'notes',
        'cancellation_reason',
        'cancelled_by',
        'cancelled_at',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'cancelled_at' => 'datetime',
        'payment_deadline' => 'datetime',
        'completed_at' => 'datetime',
        'duration_minutes' => 'integer',
        'commission_rate' => 'decimal:2',
        'platform_fee' => 'decimal:2',
        'mua_earning' => 'decimal:2',
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function mua()
    {
        return $this->belongsTo(User::class, 'mua_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // Mengambil pembayaran terakhir yang diunggah
    public function latestPayment()
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function cancelledByUser()
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    /**
     * Total pembayaran yang sudah diverifikasi admin.
     */
    public function verifiedPaidAmount(): float
    {
        return (float) $this->payments()->where('status', 'verified')->sum('amount');
    }

    /**
     * Sisa tagihan yang belum dibayar.
     */
    public function remainingAmount(): float
    {
        return max(0, round((float) $this->total_price - $this->verifiedPaidAmount(), 2));
    }

    /**
     * Nominal yang harus ditransfer untuk tipe pembayaran tertentu.
     */
    public function expectedPaymentAmount(string $type): float
    {
        if ($type === 'dp') {
            return round((float) $this->total_price * 0.5, 2);
        }

        return $this->remainingAmount();
    }

    /**
     * Apakah batas waktu pembayaran awal sudah lewat?
     */
    public function isPaymentWindowExpired(): bool
    {
        return $this->status === 'waiting_payment'
            && $this->payment_status === 'unpaid'
            && $this->payment_deadline !== null
            && $this->payment_deadline->isPast();
    }

    /**
     * Apakah pelunasan setelah DP sudah melewati batas waktu?
     * Deadline pelunasan bersifat pengingat; pembayaran tetap diterima agar
     * booking yang sudah dikonfirmasi tidak terkunci permanen.
     */
    public function isRemainingPaymentOverdue(): bool
    {
        return $this->status === 'confirmed'
            && $this->payment_status === 'dp_paid'
            && $this->remainingAmount() > 0
            && $this->payment_deadline !== null
            && $this->payment_deadline->isPast();
    }

    /**
     * Apakah booking saat ini boleh menerima unggahan pembayaran baru.
     */
    public function isPayable(): bool
    {
        if (in_array($this->status, ['cancelled', 'completed'], true)) {
            return false;
        }

        if (in_array($this->payment_status, ['fully_paid', 'released_to_mua'], true)) {
            return false;
        }

        if ($this->isPaymentWindowExpired()) {
            return false;
        }

        if ($this->status === 'waiting_payment' && $this->payment_status === 'unpaid') {
            return true;
        }

        if ($this->status === 'confirmed' && $this->payment_status === 'dp_paid') {
            return $this->remainingAmount() > 0;
        }

        return false;
    }

    /**
     * Rate komisi yang berlaku untuk booking ini.
     */
    public function commissionRate(): float
    {
        return (float) ($this->commission_rate ?? config('commission.default_rate', 5));
    }
}