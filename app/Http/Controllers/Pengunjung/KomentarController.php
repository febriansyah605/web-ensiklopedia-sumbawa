<?php

namespace App\Http\Controllers\Pengunjung;

use App\Http\Controllers\Controller;
use App\Models\Komentar;
use Illuminate\Http\Request;

class KomentarController extends Controller
{
    public function simpan(Request $request)
    {
        $data = $request->validate([
            'isi' => ['required', 'string', 'max:500'],
        ]);

        Komentar::create(['isi' => trim($data['isi'])]);

        return back()->with('komentar_ok', 'Terima kasih atas masukanmu.');
    }
}
