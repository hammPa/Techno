<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Batas waktu pembayaran
    |--------------------------------------------------------------------------
    |
    | Nilai dalam satuan jam. Deadline awal dihitung sejak MUA menerima
    | pengajuan. Jika bukti transfer ditolak, klien mendapat waktu baru
    | untuk mengunggah ulang. Setelah DP terverifikasi, klien mendapat
    | batas waktu pelunasan.
    |
    */

    'initial_deadline_hours' => (int) env('PAYMENT_INITIAL_DEADLINE_HOURS', 2),

    'reupload_deadline_hours' => (int) env('PAYMENT_REUPLOAD_DEADLINE_HOURS', 2),

    'remaining_deadline_hours' => (int) env('PAYMENT_REMAINING_DEADLINE_HOURS', 24),

];
