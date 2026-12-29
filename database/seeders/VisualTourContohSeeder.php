<?php

namespace Database\Seeders;

use App\Models\VisualTour;
use Illuminate\Database\Seeder;

class VisualTourContohSeeder extends Seeder
{
    /** Data contoh Visual 360° (gambar dari desain). Kolom url = tempat kamu menaruh link halaman 360 buatanmu. */
    public function run(): void
    {
        $data = [
            ['Istana Dalam Loka',    'assets/images/visual360/panorama-1.jpg'],
            ['Istana Bala Kuning',   'assets/images/visual360/panorama-2.jpg'],
            ['Istana Bala Puti',     'assets/images/visual360/panorama-3.jpg'],
            ['Makam Datu Puti Geti', 'assets/images/visual360/panorama-1.jpg'],
        ];

        foreach ($data as $i => [$nama, $gambar]) {
            VisualTour::updateOrCreate(
                ['nama_tempat' => $nama],
                ['gambar' => $gambar, 'url' => '#', 'urutan' => $i + 1]
            );
        }
    }
}
