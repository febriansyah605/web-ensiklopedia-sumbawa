<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Artikel, Kategori};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArtikelController extends Controller
{
    public function index(Request $r) { return $this->daftar($r, 'terbit'); }

    public function draft(Request $r) { return $this->daftar($r, 'draft'); }

    private function daftar(Request $r, string $status)
    {
        $per = in_array((int) $r->query('per'), [10, 25, 50]) ? (int) $r->query('per') : 10;
        $cari = trim((string) $r->query('cari'));
        $urut = in_array($r->query('urut'), ['judul', 'tayang_pada', 'created_at']) ? $r->query('urut') : 'created_at';
        $arah = $r->query('arah') === 'asc' ? 'asc' : 'desc';

        $artikels = Artikel::with(['kategori', 'penulis'])->where('status', $status)
            ->when($cari !== '', fn ($q) => $q->where(fn ($w) => $w->where('judul', 'like', "%$cari%")
                ->orWhereHas('kategori', fn ($k) => $k->where('nama', 'like', "%$cari%"))))
            ->orderBy($urut, $arah)->paginate($per)->withQueryString();

        return view('admin.artikel.index', compact('artikels', 'status', 'per', 'cari', 'arah'));
    }

    public function create() { return $this->formulir(new Artikel); }

    public function edit(Artikel $artikel) { return $this->formulir($artikel); }

    private function formulir(Artikel $artikel)
    {
        return view('admin.artikel.form', ['a' => $artikel, 'kategoris' => Kategori::orderBy('urutan')->get()]);
    }

    public function store(Request $r) { return $this->simpan($r, new Artikel); }

    public function update(Request $r, Artikel $artikel) { return $this->simpan($r, $artikel); }

    private function simpan(Request $r, Artikel $a)
    {
        $terbit = $r->input('aksi') === 'terbit';
        $data = $r->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'judul' => 'required|string|max:75',
            'gambar' => [$terbit && ! $a->gambar ? 'required' : 'nullable', 'image', 'max:2048'],
            'isi' => [$terbit ? 'required' : 'nullable', 'string'],
            'sumber' => 'nullable|string|max:500',
        ], [
            'required' => ':attribute wajib diisi.',
            'gambar.max' => 'Gambar maksimal 2 MB.',
            'gambar.uploaded' => 'Gambar gagal diunggah, pastikan ukurannya di bawah 2 MB.',
        ], ['kategori_id' => 'Kategori', 'judul' => 'Judul', 'gambar' => 'Gambar', 'isi' => 'Isi artikel']);

        $data['isi'] = $this->bersihkan($data['isi'] ?? '');

        if ($r->hasFile('gambar')) {
            if ($a->gambar) Storage::disk('public')->delete($a->gambar);
            $data['gambar'] = $r->file('gambar')->store('artikel', 'public');
        } else {
            unset($data['gambar']);
        }

        if (! $a->exists || $a->judul !== $data['judul']) {
            $dasar = Str::limit(Str::slug($data['judul']), 90, '') ?: 'artikel';
            $slug = $dasar;
            for ($i = 2; Artikel::where('slug', $slug)->whereKeyNot($a->id ?? 0)->exists(); $i++) $slug = "$dasar-$i";
            $data['slug'] = $slug;
        }

        $data['status'] = $terbit ? 'terbit' : 'draft';
        if ($terbit && ($a->status !== 'terbit' || ! $a->tayang_pada)) $data['tayang_pada'] = now();
        if (! $a->exists) $data['user_id'] = $r->user()->id;

        $a->fill($data)->save();

        return redirect()->route($terbit ? 'admin.artikel' : 'admin.draft')
            ->with('ok', $terbit ? 'Artikel diterbitkan.' : 'Draft disimpan.');
    }

    /** Sisakan tag format dasar; semua atribut dibuang kecuali perataan teks. */
    public static function bersihkan(string $html): string
    {
        $html = preg_replace(['~<div\b~i', '~</div>~i'], ['<p', '</p>'], $html);
        $html = strip_tags($html, '<p><br><b><strong><i><em><u><ul><ol><li>');
        $html = preg_replace_callback('~<([a-z]+)\b([^>]*)>~i', function ($m) {
            $rata = preg_match('~(?:text-align:\s*|align=")(left|right|center|justify)~i', $m[2], $x)
                ? ' style="text-align:' . strtolower($x[1]) . '"' : '';
            return '<' . strtolower($m[1]) . $rata . '>';
        }, $html);

        if (trim(str_replace('&nbsp;', ' ', strip_tags($html))) === '') return '';

        return $html === strip_tags($html) ? "<p>$html</p>" : $html;
    }

    public function destroy(Artikel $artikel)
    {
        if ($artikel->gambar) Storage::disk('public')->delete($artikel->gambar);
        $artikel->delete();

        return back()->with('ok', 'Artikel dihapus.');
    }
}
