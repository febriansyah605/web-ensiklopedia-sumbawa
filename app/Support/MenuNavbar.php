<?php

namespace App\Support;

use App\Models\Artikel;
use App\Models\Kategori;
use Illuminate\Support\Str;

/**
 * Menyiapkan data navbar pengunjung dari database:
 *  - dropdown : judul + tautan artikel terbit per kategori
 *  - tautan   : tautan langsung untuk menu tanpa dropdown (Bahasa -> artikel Bahasa)
 */
class MenuNavbar
{
    public static function data(): array
    {
        $dropdown = [];
        $tautan = [];

        $kategoris = Kategori::orderBy('urutan')->get();

        foreach ($kategoris as $k) {
            $kunci = $k->slug ?: Str::slug($k->nama);

            $artikels = Artikel::where('kategori_id', $k->id)
                ->where('status', 'terbit')
                ->orderBy('id')
                ->get(['judul', 'slug']);

            $dropdown[$kunci] = $artikels->map(fn ($a) => [
                'judul' => $a->judul,
                'url'   => url('/artikel/' . $a->slug),
            ])->all();

            if ($artikels->isNotEmpty()) {
                $tautan[$kunci] = url('/artikel/' . $artikels->first()->slug);
            }
        }

        return ['dropdown' => $dropdown, 'tautan' => $tautan];
    }
}
