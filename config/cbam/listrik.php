<?php

return [
    'label' => 'Listrik',
    'faktor_kategori' => 'Listrik',
    'faktor_label' => 'Sumber listrik',
    'jumlah_label' => 'Konsumsi listrik (kWh)',
    'tanggal_mode' => 'bulan',   // 'bulan' = periode bulan + tahun, tanpa ini = tanggal biasa
    'tanggal_label' => 'Periode konsumsi (bulan dan tahun)',
    'extra' => [
        ['name' => 'nomor_meter', 'label' => 'Nomor meter', 'type' => 'text', 'required' => false],
    ],
];