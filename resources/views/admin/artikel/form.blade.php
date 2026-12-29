@extends('admin.layout')
@section('judul', $a->exists ? 'Edit Artikel' : 'Tambah Artikel')
@section('isi')
<form id="form" method="POST" enctype="multipart/form-data" action="{{ $a->exists ? route('admin.artikel.update', $a) : route('admin.artikel.store') }}">
    @csrf
    @if ($a->exists) @method('PUT') @endif
    <div class="ingat">
        <p>ⓘ SEBELUM MENULIS PASTIKAN DATA ATAU RUJUKAN JELAS DAN<br>SUDAH TERVERIFIKASI KEBENARANNYA</p>
        <button name="aksi" value="draft" class="t-draft">DRAFT</button>
        <button name="aksi" value="terbit" class="t-unggah">UNGGAH</button>
    </div>
    @if ($errors->any())<p class="pesan salah">{{ implode(' ', $errors->all()) }}</p>@endif
    <div class="lembar isian">
        <select name="kategori_id">
            <option value="">Pilih Kategori</option>
            @foreach ($kategoris as $k)
                <option value="{{ $k->id }}" @selected(old('kategori_id', $a->kategori_id) == $k->id)>{{ $k->nama }}</option>
            @endforeach
        </select>
        <input class="judul" name="judul" id="judul" maxlength="75" placeholder="MASUKAN JUDUL ARTIKEL DISINI" value="{{ old('judul', $a->judul) }}">
        <small id="sisa"></small>
        <label class="unggah">
            <input type="file" name="gambar" id="gambar" accept="image/*" hidden>
            <img id="pratinjau" alt="" @if($a->gambar) src="{{ asset('storage/' . $a->gambar) }}" @else hidden @endif>
            <span>🖼 Sisipkan Gambar (maks 2 MB)</span>
        </label>
        <div class="alat">
            @foreach (['undo' => '↶', 'redo' => '↷', 'bold' => '<b>B</b>', 'italic' => '<i>I</i>', 'underline' => '<u>U</u>', 'insertUnorderedList' => '• ≡', 'insertOrderedList' => '1. ≡', 'justifyLeft' => 'Kiri', 'justifyCenter' => 'Tengah', 'justifyRight' => 'Kanan', 'justifyFull' => 'Rata'] as $cmd => $ikon)
                <button type="button" data-cmd="{{ $cmd }}">{!! $ikon !!}</button>
            @endforeach
        </div>
        <div id="editor" contenteditable data-kosong="Masukan Artikel Disini"></div>
        <small class="kata" id="kata"></small>
        <textarea name="isi" id="isi" hidden>{{ old('isi', $a->isi) }}</textarea>
        <label class="sumber"><b>Sumber:</b> <input name="sumber" placeholder="tulis sumber, referensi atau rujukan tulisan disini" value="{{ old('sumber', $a->sumber) }}"></label>
    </div>
</form>
@endsection
@push('skrip')
<script>
editor.innerHTML = isi.value;
document.execCommand('defaultParagraphSeparator', false, 'p');
const hitung = () => {
    sisa.textContent = (75 - judul.value.length) + '/75 Remaining';
    kata.textContent = (editor.innerText.trim().match(/\S+/g) || []).length + ' WORDS';
    if (!editor.textContent) editor.innerHTML = '';
};
judul.oninput = editor.oninput = hitung; hitung();
document.querySelectorAll('[data-cmd]').forEach(b => b.onmousedown = e => {
    e.preventDefault(); document.execCommand(b.dataset.cmd); hitung();
});
editor.onpaste = e => { e.preventDefault(); document.execCommand('insertText', false, e.clipboardData.getData('text/plain')); };
gambar.onchange = () => { if (gambar.files[0]) { pratinjau.src = URL.createObjectURL(gambar.files[0]); pratinjau.hidden = false; } };
document.getElementById('form').addEventListener('submit', () => isi.value = editor.innerHTML);
</script>
@endpush
