<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Periode Program Magang (Senin - Jumat)
    |--------------------------------------------------------------------------
    | Tanggal mulai dan berakhir digunakan untuk menghitung total hari kerja
    | (Senin s.d. Jumat) serta persentase pengisian To-Do List dan Absensi Harian.
    | Ubah tanggal di bawah (atau via .env) jika masa magang diperpanjang (extend).
    */
    'start_date' => env('INTERNSHIP_START_DATE', '2026-10-22'),
    'end_date'   => env('INTERNSHIP_END_DATE', '2026-12-18'),
];
