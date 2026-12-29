<?php

/*
 | Daftar menu navbar pengunjung.
 | 'kunci'  : harus sama dengan slug kategori di database (lowercase, pakai tanda hubung).
 | 'left' & 'width' : posisi dalam persen, disalin dari desain Figma (lebar 1512px).
 | 'tipe'   : 'link' = langsung buka halaman, 'dropdown' = klik membuka daftar artikel.
 */
return [
    'menu' => [
        ['kunci' => 'beranda',             'label' => 'Beranda',             'left' => 27.6, 'width' => 6.0,  'tipe' => 'link'],
        ['kunci' => 'sejarah',             'label' => 'Sejarah',             'left' => 33.5, 'width' => 6.0,  'tipe' => 'dropdown'],
        ['kunci' => 'adat-istiadat',       'label' => 'Adat Istiadat',       'left' => 39.5, 'width' => 7.5,  'tipe' => 'dropdown'],
        ['kunci' => 'bahasa',              'label' => 'Bahasa',              'left' => 47.0, 'width' => 6.0,  'tipe' => 'link'],
        ['kunci' => 'pakaian-adat',        'label' => 'Pakaian Adat',        'left' => 52.9, 'width' => 7.5,  'tipe' => 'dropdown'],
        ['kunci' => 'kesenian',            'label' => 'Kesenian',            'left' => 60.4, 'width' => 7.5,  'tipe' => 'dropdown'],
        ['kunci' => 'kuliner-lokal',       'label' => 'Kuliner Lokal',       'left' => 68.0, 'width' => 7.5,  'tipe' => 'dropdown'],
        ['kunci' => 'wisata-cagar-budaya', 'label' => 'Wisata Cagar Budaya', 'left' => 75.5, 'width' => 11.8, 'tipe' => 'dropdown', 'kanan' => true],
    ],
];
