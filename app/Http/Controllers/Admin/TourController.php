<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{TourHotspot, TourScene, VisualTour};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TourController extends Controller
{
    public function index(Request $r) { return $this->daftar($r, 'terbit'); }

    /** Halaman Draft: slider memilih Artikel (controller lama) atau Virtual Tour. */
    public function draftGabungan(Request $r)
    {
        return $r->query('jenis') === 'tour'
            ? $this->daftar($r, 'draft')
            : app(ArtikelController::class)->draft($r);
    }

    private function daftar(Request $r, string $status)
    {
        $per = in_array((int) $r->query('per'), [10, 25, 50]) ? (int) $r->query('per') : 10;
        $cari = trim((string) $r->query('cari'));
        $arah = $r->query('arah') === 'asc' ? 'asc' : 'desc';
        $urut = $r->query('urut') === 'nama_tempat' ? 'nama_tempat' : 'created_at';

        $tours = VisualTour::where('status', $status)
            ->when($cari !== '', fn ($q) => $q->where('nama_tempat', 'like', "%$cari%"))
            ->orderBy($urut, $arah)->paginate($per)->withQueryString();

        return view('admin.tour.index', compact('tours', 'status', 'per', 'cari', 'arah'));
    }

    public function form(?VisualTour $tour = null)
    {
        $tour ??= new VisualTour;
        $scenes = $tour->exists ? $tour->scenes()->orderBy('id')->get() : collect();
        $data = [
            'id' => $tour->id,
            'nama' => $tour->exists && $tour->nama_tempat !== 'Tanpa judul' ? $tour->nama_tempat : '',
            'awal' => $tour->scene_awal_id,
            'scenes' => $scenes->map(fn ($s) => $this->dataScene($s))->values(),
            'hotspots' => TourHotspot::whereIn('scene_id', $scenes->pluck('id'))->get()
                ->map(fn ($h) => $h->only('scene_id', 'target_scene_id', 'yaw', 'pitch'))->values(),
        ];

        return view('admin.tour.editor', compact('data'));
    }

    private function dataScene(TourScene $s): array
    {
        return ['id' => $s->id, 'nama' => $s->nama, 'url' => asset('storage/' . $s->gambar)];
    }

    /** Unggah satu gambar 360° ke media pool. Tour draft dibuat otomatis pada unggahan pertama. */
    public function media(Request $r)
    {
        $r->validate(['file' => 'required|image|max:30720', 'tour_id' => 'nullable|exists:visual_tours,id']);
        $tour = $r->filled('tour_id') ? VisualTour::find($r->input('tour_id'))
            : VisualTour::create(['nama_tempat' => 'Tanpa judul', 'gambar' => '', 'url' => '#', 'status' => 'draft']);
        $f = $r->file('file');
        $s = $tour->scenes()->create([
            'nama' => Str::limit(pathinfo($f->getClientOriginalName(), PATHINFO_FILENAME), 140, ''),
            'gambar' => $f->store('tour', 'public'),
        ]);

        return response()->json(['tour_id' => $tour->id, 'scene' => $this->dataScene($s)]);
    }

    public function hapusScene(TourScene $scene)
    {
        Storage::disk('public')->delete($scene->gambar);
        $tour = $scene->tour;
        if ($tour->scene_awal_id === $scene->id) $tour->update(['scene_awal_id' => null]);
        $scene->delete();

        return response()->json(['ok' => true]);
    }

    public function simpan(Request $r, ?VisualTour $tour = null)
    {
        $d = $r->validate([
            'nama' => [$r->input('aksi') === 'terbit' ? 'required' : 'nullable', 'string', 'max:100'],
            'aksi' => 'required|in:draft,terbit',
            'awal' => 'nullable|integer',
            'hotspots' => 'nullable|array',
        ], ['nama.required' => 'Nama virtual tour wajib diisi sebelum diunggah.']);
        $terbit = $d['aksi'] === 'terbit';

        $tour ??= VisualTour::create(['nama_tempat' => 'Tanpa judul', 'gambar' => '', 'url' => '#', 'status' => 'draft']);
        $ids = $tour->scenes()->pluck('id')->all();
        $awal = in_array((int) ($d['awal'] ?? 0), $ids) ? (int) $d['awal'] : null;

        if ($terbit && ! $awal) {
            return response()->json(['message' => 'Seret minimal satu gambar ke kanvas sebagai titik awal sebelum diunggah.'], 422);
        }

        TourHotspot::whereIn('scene_id', $ids)->delete();
        foreach ($d['hotspots'] ?? [] as $h) {
            if (in_array((int) ($h['scene_id'] ?? 0), $ids) && in_array((int) ($h['target_scene_id'] ?? 0), $ids)) {
                TourHotspot::create([
                    'scene_id' => (int) $h['scene_id'], 'target_scene_id' => (int) $h['target_scene_id'],
                    'yaw' => (float) $h['yaw'], 'pitch' => (float) $h['pitch'],
                ]);
            }
        }

        $tour->update([
            'nama_tempat' => ($d['nama'] ?? '') !== '' ? $d['nama'] : 'Tanpa judul',
            'status' => $terbit ? 'terbit' : 'draft',
            'scene_awal_id' => $awal,
            'gambar' => $awal ? $tour->scenes()->find($awal)->gambar : '',
            'url' => $terbit ? route('tour.tampil', $tour, false) : '#',
        ]);
        session()->flash('ok', $terbit ? 'Virtual 360° diunggah.' : 'Draft disimpan.');

        return response()->json(['redirect' => $terbit ? route('admin.tour') : route('admin.draft', ['jenis' => 'tour'])]);
    }

    public function destroy(VisualTour $tour)
    {
        foreach ($tour->scenes as $s) Storage::disk('public')->delete($s->gambar);
        $tour->delete();

        return back()->with('ok', 'Visual 360° dihapus.');
    }
}
