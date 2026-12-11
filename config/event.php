<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Tanggal Event MJE
    |--------------------------------------------------------------------------
    | Daftar tanggal pelaksanaan event per hari (Hari 1, 2, 3).
    */
    'dates' => [
        1 => env('EVENT_DAY_1', '2025-09-12'),
        2 => env('EVENT_DAY_2', '2025-09-13'),
        3 => env('EVENT_DAY_3', '2025-09-14'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Waktu Pengundian Doorprize
    |--------------------------------------------------------------------------
    */
    'lottery_draw_time' => env('EVENT_LOTTERY_DRAW_TIME', '2025-09-14 20:00:00'),

    /*
    |--------------------------------------------------------------------------
    | Kategori Tenan Standar
    |--------------------------------------------------------------------------
    | Key disimpan di database, value ditampilkan pada UI.
    */
    'categories' => [
        'makanan' => 'Makanan',
        'multi_produk' => 'Multi Produk',
        'pcr' => 'Ranting/Cabang (PCR/PCM)',
    ],
];
