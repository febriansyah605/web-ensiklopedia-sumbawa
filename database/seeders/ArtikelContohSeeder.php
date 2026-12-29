<?php

namespace Database\Seeders;

use App\Models\Artikel;
use App\Models\Kategori;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Artikel contoh dengan judul persis seperti dropdown di desain (urutan = urutan tampil).
 * Aman dijalankan berulang kali: php artisan db:seed --class=ArtikelContohSeeder
 * Isi artikel hanya penanda sementara; nanti diganti lewat panel admin.
 */
class ArtikelContohSeeder extends Seeder
{
    public function run(): void
    {
        // Contoh dari tahap 3 yang judulnya berbeda dari desain dihapus agar tidak dobel di dropdown.
        Artikel::whereIn('slug', [
            'cagar-budaya-sarkofagus-ai-renung',
            'cagar-budaya-istana-dalam-loka',
            'cagar-budaya-makam-gunung-setia',
            'istana-bala-putih',
            'mungka-ritus-budaya-masyarakat-tepal',
        ])->delete();

        $kat = Kategori::all()->keyBy(fn ($k) => $k->slug ?: Str::slug($k->nama));

        $data = [
            'sejarah' => ['Lahirnya Sultan', 'Sultan-Sultan Sumbawa', 'Pemerintahan Sumbawa', 'Istana Kesultanan Sumbawa', 'Peralihan Pemerintahan Sumbawa'],
            'adat-istiadat' => ['Pernikahan', 'Biso Tian', 'Gunting Bulu', 'Basunat', 'Tama Lamong', 'Turen Tana'],
            'bahasa' => ['Ragam Basa di Tana Samawa'],
            'pakaian-adat' => [
                'Pangkenang Lonas Pabite', 'Pangkenang Lonas Panempu', 'Pangkenang Salonang Anting', 'Pangkenang Rama Nempu',
                'Pangkenang Pajatu Juran', 'Pangkenang Pasak Kanadi', 'Pangkenang Pasak Panempu', 'Pangkenang Manca Kanadi',
                'Pangkenang Lante Gadu', 'Pangkenang Lante Lumar', 'Pangkenang Batedung Tuntang',
            ],
            'kesenian' => [
                'Ragam Serunai', 'Gong Genang', 'Sakeco', 'Bagandang Nuja', 'Malangko', 'Balawas Ulan',
                'Saketa / Bagero', 'Tari Tana Eneng Ujan', 'Tari Tanak Juran', 'Tari Tanak Mulir', 'Tari Nguri',
            ],
            'kuliner-lokal' => ['Sepat', 'Gecok', 'Singang', 'Pelu Lenga', 'Rambarang', 'Manjareal', 'Permen Jadi', 'Puti Mandi', 'Janda Berenang'],
            'wisata-cagar-budaya' => [
                'Istana Dalam Loka', 'Istana Bala Puti', 'Istana Bala Kuning', 'Bala Datu Ranga', 'Makam Sampar',
                'Makam Masjid Agung', 'Makam Gunung Setia', 'Sarkofagus Ai Renung', 'Buen Ai Awak',
            ],
        ];

        // Tanggal tayang tertentu mengikuti kartu di Beranda desainmu.
        $tanggal = [
            'Makam Gunung Setia'   => '2026-08-31 09:00:00',
            'Istana Dalam Loka'    => '2026-10-20 09:00:00',
            'Istana Bala Puti'     => '2026-11-10 09:00:00',
            'Sarkofagus Ai Renung' => '2026-10-01 09:00:00',
        ];

        $hari = 0;
        foreach ($data as $kunci => $judulList) {
            if (! isset($kat[$kunci])) {
                $this->command?->warn("Kategori '$kunci' tidak ditemukan, dilewati.");
                continue;
            }
            foreach ($judulList as $judul) {
                $hari++;
                Artikel::updateOrCreate(
                    ['slug' => Str::slug($judul)],
                    [
                        'kategori_id' => $kat[$kunci]->id,
                        'judul'       => $judul,
                        'isi'         => '<p>Isi artikel contoh. Akan diganti dengan isi asli dari panel admin.</p>',
                        'sumber'      => 'Bidang Kebudayaan - Dinas Pendidikan dan Kebudayaan Kabupaten Sumbawa',
                        'status'      => 'terbit',
                        'tayang_pada' => $tanggal[$judul] ?? now()->setDate(2026, 1, 1)->addDays($hari),
                    ]
                );
            }
        }
    }
}
