<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Google Analytics 4
    |--------------------------------------------------------------------------
    |
    | Isi GOOGLE_ANALYTICS_ID dengan Measurement ID dari properti GA4
    | (format: G-XXXXXXXXXX). Jika env tidak diisi, default proyek TemuMUA
    | di bawah yang dipakai. Selama nilainya kosong atau ANALYTICS_ENABLED
    | bernilai false, seluruh snippet dan banner consent tidak dirender.
    |
    */

    /*
    | Catatan: di properti GA4, matikan "Page changes based on browser history
    | events" (Enhanced measurement > Page views > advanced settings) agar
    | page_view virtual dari perpindahan tab tidak dihitung dua kali.
    */

    'ga4_id' => trim((string) env('GOOGLE_ANALYTICS_ID', 'G-9HNJZ6GSES')),

    'enabled' => filter_var(env('ANALYTICS_ENABLED', true), FILTER_VALIDATE_BOOLEAN),

    /*
    | Aktifkan hanya saat menguji di DebugView (jangan di produksi).
    */
    'debug' => filter_var(env('ANALYTICS_DEBUG', false), FILTER_VALIDATE_BOOLEAN),

];
