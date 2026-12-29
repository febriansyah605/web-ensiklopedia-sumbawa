<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Tentang, Video, VisualTour};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KontenController extends Controller
{
    public function video()
    {
        return view('admin.video.index', ['videos' => Video::latest()->get()]);
    }

    public function videoForm(?Video $video = null)
    {
        return view('admin.video.form', ['v' => $video ?? new Video]);
    }

    public function videoSimpan(Request $r, ?Video $video = null)
    {
        $data = $r->validate([
            'judul' => 'required|string|max:30',
            'url' => ['required', 'url', 'max:255', function ($a, $nilai, $gagal) {
                if (! Video::ambilYoutubeId($nilai)) $gagal('Link harus berupa video YouTube.');
            }],
            'deskripsi' => 'nullable|string|max:4000',
        ]);
        $data['youtube_id'] = Video::ambilYoutubeId($data['url']);
        // deskripsi dari editor: hanya tag format dasar yang disimpan
        $data['deskripsi'] = isset($data['deskripsi']) ? strip_tags($data['deskripsi'], '<p><br><b><strong><i><em><u><ul><ol><li><div><span>') : null;
        ($video ?? new Video)->fill($data)->save();

        return redirect()->route('admin.video')->with('ok', 'Video disimpan.');
    }

    public function videoHapus(Video $video)
    {
        $video->delete();

        return redirect()->route('admin.video')->with('ok', 'Video dihapus.');
    }

    public function tour()
    {
        $tours = VisualTour::orderBy('urutan')->orderBy('id')->get()->each(function ($t) {
            $g = (string) $t->gambar;
            $t->gambar_url = str_starts_with($g, 'http') ? $g
                : (file_exists(public_path($g)) ? asset($g) : asset('storage/' . $g));
        });

        return view('admin.tour', compact('tours'));
    }

    public function tourHapus(VisualTour $tour)
    {
        $tour->delete();

        return back()->with('ok', 'Visual 360° dihapus.');
    }

    public function tentang()
    {
        return view('admin.tentang.index', $this->dataTentang());
    }

    public function tentangForm()
    {
        return view('admin.tentang.form', $this->dataTentang());
    }

    private function dataTentang(): array
    {
        $t = Tentang::first();
        $isi = (string) $t?->kata_sambutan;
        if ($isi === '') {
            $isi = view('partials.sambutan-desain')->render();
        } elseif ($isi === strip_tags($isi)) {
            $isi = '<p>' . implode('</p><p>', array_map('e', preg_split('/\R+/', trim($isi)))) . '</p>';
        }

        return [
            'isi' => $isi,
            'logo' => $t?->logo ? asset('storage/' . $t->logo) : asset('assets/images/sambutan/foto-sambutan.png'),
        ];
    }

    public function tentangSimpan(Request $r)
    {
        $r->validate(['logo' => 'nullable|image|max:2048', 'isi' => 'required|string']);
        $t = Tentang::first() ?? new Tentang;

        if ($r->hasFile('logo')) {
            if ($t->logo) Storage::disk('public')->delete($t->logo);
            $t->logo = $r->file('logo')->store('tentang', 'public');
        }
        $t->kata_sambutan = ArtikelController::bersihkan($r->input('isi'));
        $t->save();

        return redirect()->route('admin.tentang')->with('ok', 'Kata sambutan disimpan.');
    }
}
