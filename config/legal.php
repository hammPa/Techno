<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Identitas pengelola & informasi legal
    |--------------------------------------------------------------------------
    |
    | Nilai-nilai ini ditampilkan pada halaman Syarat & Ketentuan dan
    | Kebijakan Privasi. Isi melalui environment variable di .env sebelum
    | situs dipakai di production.
    |
    */

    'operator_name' => env('LEGAL_OPERATOR_NAME') ?: '[Nama badan usaha/pengelola]',
    'contact_email' => env('LEGAL_CONTACT_EMAIL') ?: '[email resmi]',
    'contact_address' => env('LEGAL_CONTACT_ADDRESS') ?: '[alamat resmi]',
    'effective_date' => env('LEGAL_EFFECTIVE_DATE') ?: '18 Desember 2026',
    'version' => env('LEGAL_VERSION') ?: '1.0',

];
