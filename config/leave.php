<?php

return [
    // Libur nasional yang tanggalnya tetap tiap tahun (format bulan-tanggal)
    'fixed_holidays' => ['01-01', '05-01', '06-01', '08-17', '12-25'],

    // Libur yang tanggalnya berubah tiap tahun (format Y-m-d).
    // Isi dari SKB 3 Menteri tiap tahun, misalnya Idul Fitri, Nyepi, Waisak.
    'holidays' => [
        // '2027-03-10',
    ],
    'work_start' => '08:00',
    'work_end' => '17:00',
];
