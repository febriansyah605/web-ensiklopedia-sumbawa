@extends('admin.layout')
@section('judul', 'Form Video')
@push('gaya')<link rel="stylesheet" href="{{ asset('assets/css/form-video.css') }}">@endpush
@section('isi')
@if (session('ok'))<p class="pesan">{{ session('ok') }}</p>@endif
@if ($errors->any())<p class="pesan salah">{{ implode(' ', $errors->all()) }}</p>@endif
<form id="form" method="POST" action="{{ route('admin.video.simpan', $v->exists ? $v : null) }}">
    @csrf
    <div class="lembar isian">
        <input class="judul" name="judul" maxlength="30" required placeholder="MASUKAN JUDUL VIDEO DISINI" value="{{ old('judul', $v->judul) }}">
        <small>Maksimal 30 karakter</small>
        <input class="link-video" type="url" name="url" required placeholder="Tempel link YouTube di sini" value="{{ old('url', $v->url) }}">
        <div class="alat">
            @foreach (['undo' => '↶', 'redo' => '↷', 'bold' => '<b>B</b>', 'italic' => '<i>I</i>', 'underline' => '<u>U</u>', 'insertUnorderedList' => '• ≡', 'insertOrderedList' => '1. ≡', 'justifyLeft' => 'Kiri', 'justifyCenter' => 'Tengah', 'justifyRight' => 'Kanan', 'justifyFull' => 'Rata'] as $cmd => $ikon)
                <button type="button" data-cmd="{{ $cmd }}">{!! $ikon !!}</button>
            @endforeach
        </div>
        <div id="editor" contenteditable data-kosong="Masukan Deskripsi Video Disini"></div>
        <textarea name="deskripsi" id="isi" hidden>{{ old('deskripsi', $v->getRawOriginal('deskripsi')) }}</textarea>
    </div>
</form>
<div class="bawah">
    @if ($v->exists)
        <form method="POST" action="{{ route('admin.video.hapus', $v) }}" onsubmit="return confirm('Hapus video ini?')">
            @csrf @method('DELETE')
            <button class="t-draft">HAPUS</button>
        </form>
    @else
        <a class="t-draft" href="{{ route('admin.video') }}">BATAL</a>
    @endif
    <button class="t-unggah" form="form">UNGGAH</button>
</div>
@endsection
@push('skrip')
<script>
editor.innerHTML = isi.value;
document.execCommand('defaultParagraphSeparator', false, 'p');
const bersih = () => { if (!editor.textContent.trim()) editor.innerHTML = ''; };
editor.oninput = bersih;
document.querySelectorAll('[data-cmd]').forEach(b => b.onmousedown = e => {
    e.preventDefault(); document.execCommand(b.dataset.cmd); bersih();
});
editor.onpaste = e => { e.preventDefault(); document.execCommand('insertText', false, e.clipboardData.getData('text/plain')); };
document.getElementById('form').addEventListener('submit', () => { bersih(); isi.value = editor.innerHTML; });
</script>
@endpush
