<?php

namespace App\Http\Controllers\Pengunjung;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Kategori;
use App\Models\Tentang;
use App\Models\Video;
use App\Models\VisualTour;
use Illuminate\Support\Facades\Schema;

class BerandaController extends Controller
{
    public function index()
    {
        // Slideshow hero: satu artikel terbit terbaru (yang punya gambar) dari tiap kategori.
        $slides = Kategori::orderBy('urutan')->get()
            ->map(fn ($k) => Artikel::terbit()->reorder()
                ->where('kategori_id', $k->id)->whereNotNull('gambar')
                ->orderByRaw('COALESCE(tayang_pada, created_at) DESC')->first())
            ->filter()
            ->map(fn ($a) => asset('storage/' . $a->gambar))
            ->values()->all();

        // Kata Sambutan: dibaca dari tabel tentangs bila ada, kalau tidak pakai teks dari desain.
        $teks = $this->ambilKolom(['sambutan', 'kata_sambutan', 'isi', 'teks']);
        $foto = $this->ambilKolom(['foto', 'logo', 'gambar']);
        // Isi dari editor admin berupa HTML: ubah ke baris teks untuk cuplikan.
        $teks = html_entity_decode(strip_tags(preg_replace('~</p>|</li>|<br\s*/?>~i', "\n", (string) $teks)), ENT_QUOTES | ENT_HTML5);

        $sambutan = $teks
            ? preg_split('/\R+/', trim($teks))
            : [
                "Assalamu'alaikum Warahmatullahi Wabarakatuh.",
                'Selamat datang di Ensiklopedia Kebudayaan Sumbawa.',
                'Aplikasi ini merupakan luaran Penelitian Dosen Pemula (PDP) tahun 2018 yang dibiayai oleh Kementerian Riset, Teknologi, dan Pendidikan Tinggi. Penelitian tersebut dilaksanakan oleh dosen Program Studi Informatika, Fakultas Teknik, Universitas Teknologi Sumbawa, yaitu Ibu Shinta Esabella, S.T., M.T.I. (NIDN 0814078603) sebagai ketua dan Bapak Saiful Khair, S.Si., M.Si. (NIDN 0812128901) sebagai anggota.',
            ];

        // 3 artikel terbit terbaru (kartu di Beranda) dan 4 video terbaru.
        $artikelTerbaru = Artikel::terbit()->limit(3)->get();
        $videos = Video::orderByDesc('created_at')->limit(4)->get();

        // Visual 360°: urut sesuai kolom urutan. Kolom gambar boleh berisi link http, path di folder public
        // (mis. assets/images/visual360/a.jpg), atau path storage.
        $visuals = VisualTour::where('status', 'terbit')->orderBy('urutan')->orderBy('id')->get()->map(function ($t) {
            $g = (string) $t->gambar;
            $t->gambar_url = str_starts_with($g, 'http') ? $g
                : (file_exists(public_path($g)) ? asset($g) : asset('storage/' . $g));
            return $t;
        });

        return view('pengunjung.beranda', [
            'slides'         => $slides,
            'sambutan'       => $sambutan,
            'fotoSambutan'   => $foto ? asset('storage/' . $foto) : asset('assets/images/sambutan/foto-sambutan.png'),
            'artikelTerbaru' => $artikelTerbaru,
            'videos'         => $videos,
            'visuals'        => $visuals,
        ]);
    }

    /** Ambil kolom pertama yang ada & terisi dari baris pertama tabel tentangs. */
    private function ambilKolom(array $kandidat): ?string
    {
        $t = Tentang::first();
        if (! $t) {
            return null;
        }
        foreach ($kandidat as $kolom) {
            if (Schema::hasColumn('tentangs', $kolom) && filled($t->{$kolom})) {
                return (string) $t->{$kolom};
            }
        }
        return null;
    }
}
