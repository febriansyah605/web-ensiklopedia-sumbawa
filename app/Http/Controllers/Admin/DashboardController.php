<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Artikel, Kategori, Komentar, Video, VisualTour};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $kategoris = Kategori::orderBy('urutan')->get();
        $periode = [
            'hari' => now()->startOfDay(), 'minggu' => now()->subDays(7),
            'bulan' => now()->subDays(30), 'tahun' => now()->subYear(),
        ];
        $grafik = [];
        foreach ($periode as $nama => $sejak) {
            $hitung = DB::table('kunjungans')->where('dikunjungi_pada', '>=', $sejak)
                ->groupBy('kategori_id')->selectRaw('kategori_id, count(*) as n')->pluck('n', 'kategori_id');
            $grafik[$nama] = $kategoris->map(fn ($k) => ['nama' => $k->nama, 'n' => (int) ($hitung[$k->id] ?? 0)])->values();
        }

        $per = in_array((int) $request->query('per'), [10, 25, 50]) ? (int) $request->query('per') : 10;
        $cari = trim((string) $request->query('cari'));

        return view('admin.dashboard', [
            'angka' => [
                'Jumlah Kategori' => $kategoris->count(),
                'Jumlah Artikel' => Artikel::terbit()->count(),
                'Jumlah Video' => Video::count(),
                'Jumlah Visual 360°' => VisualTour::count(),
            ],
            'grafik' => $grafik,
            'komentar' => Komentar::when($cari !== '', fn ($q) => $q->where('isi', 'like', "%$cari%"))
                ->latest()->paginate($per)->withQueryString(),
            'per' => $per,
            'cari' => $cari,
        ]);
    }

    public function hapusKomentar(Komentar $komentar)
    {
        $komentar->delete();

        return back();
    }
}
