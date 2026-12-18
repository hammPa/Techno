<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Platform Settings
    |--------------------------------------------------------------------------
    |
    | Nilai default ini dipakai jika admin belum menyimpan pengaturan rekening
    | melalui panel admin. Data aktual disimpan di tabel settings.
    |
    */
    'bank_accounts' => [
        [
            'bank' => 'BCA',
            'account' => '8735-0921-12',
            'holder' => 'TemuMUA Indonesia',
        ],
        [
            'bank' => 'DANA / GoPay',
            'account' => '0812-3456-7890',
            'holder' => 'Admin TemuMUA',
        ],
    ],
];
