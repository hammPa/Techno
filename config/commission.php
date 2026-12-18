<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Platform Commission
    |--------------------------------------------------------------------------
    |
    | Persentase komisi platform yang diambil dari setiap booking yang selesai.
    | Nilai ini disimpan sebagai snapshot pada booking agar perubahan rate di
    | masa depan tidak mengubah perhitungan saldo historis MUA.
    |
    */
    'default_rate' => (float) env('PLATFORM_COMMISSION_RATE', 5),

    /*
    |--------------------------------------------------------------------------
    | Minimum Payout
    |--------------------------------------------------------------------------
    */
    'min_payout' => (float) env('MIN_PAYOUT_AMOUNT', 50000),
];
