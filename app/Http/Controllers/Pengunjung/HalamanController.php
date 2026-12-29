<?php

namespace App\Http\Controllers\Pengunjung;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Tentang;
use App\Models\Video;
use Illuminate\Support\Facades\DB;

class HalamanController extends Controller
{
    public function sambutan()
    {
        $t = Tentang::first();

        return view('pengunjung.sambutan', [
            'teks' => $t?->kata_sambutan,
            'foto' => $t?->logo ? asset('storage/' . $t->logo) : asset('assets/images/sambutan/foto-sambutan.png'),
        ]);
    }

    public function daftar()
    {
        return view('pengunjung.daftar', ['artikels' => Artikel::terbit()->get()]);
    }

    public function artikel(string $slug)
    {
        $artikel = Artikel::terbit()->where('slug', $slug)->firstOrFail();

        return view('pengunjung.artikel', compact('artikel'));
    }

    /** Dicatat untuk grafik "Kategori Populer" di dashboard admin, hanya setelah pengunjung bertahan 6 detik (dikirim oleh kunjungan.js). */
    public function catatKunjungan(string $slug)
    {
        $artikel = Artikel::terbit()->where('slug', $slug)->firstOrFail();

        DB::table('kunjungans')->insert([
            'kategori_id' => $artikel->kategori_id,
            'artikel_id' => $artikel->id,
            'dikunjungi_pada' => now(),
        ]);

        return response()->noContent();
    }

    public function video()
    {
        return view('pengunjung.video', ['videos' => Video::latest()->get()]);
    }
}
