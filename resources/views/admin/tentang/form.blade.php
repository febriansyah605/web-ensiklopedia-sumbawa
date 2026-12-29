@extends('admin.layout')
@section('judul', 'Edit Tentang')
@section('isi')
@if (session('ok'))<p class="pesan">{{ session('ok') }}</p>@endif
@if ($errors->any())<p class="pesan salah">{{ implode(' ', $errors->all()) }}</p>@endif
<form id="form" method="POST" enctype="multipart/form-data" action="{{ route('admin.tentang.simpan') }}">
    @csrf
    <div class="lembar isian">
        <label class="unggah">
            <input type="file" name="logo" id="logo" accept="image/*" hidden>
            <img id="pratinjau" src="{{ $logo }}" alt="">
            <span>🖼 Masukan Logo Website Ensiklopedia</span>
        </label>
        <div class="alat">
            @foreach (['undo' => '↶', 'redo' => '↷', 'bold' => '<b>B</b>', 'italic' => '<i>I</i>', 'underline' => '<u>U</u>', 'insertUnorderedList' => '• ≡', 'insertOrderedList' => '1. ≡', 'justifyLeft' => 'Kiri', 'justifyCenter' => 'Tengah', 'justifyRight' => 'Kanan', 'justifyFull' => 'Rata'] as $cmd => $ikon)<button type="button" data-cmd="{{ $cmd }}">{!! $ikon !!}</button>@endforeach
        </div>
        <div id="editor" contenteditable data-kosong="Masukan Paragraf Kata Sambutan">{!! old('isi', $isi) !!}</div>
        <textarea name="isi" id="isi" hidden></textarea>
    </div>
    <div class="bawah">
        <a class="t-draft" href="{{ route('admin.tentang') }}">BATAL</a>
        <button class="t-unggah">SIMPAN</button>
    </div>
</form>
@endsection
@push('skrip')
<script>
document.execCommand('defaultParagraphSeparator', false, 'p');
document.querySelectorAll('[data-cmd]').forEach(b => b.onmousedown = e => { e.preventDefault(); document.execCommand(b.dataset.cmd); });
editor.onpaste = e => { e.preventDefault(); document.execCommand('insertText', false, e.clipboardData.getData('text/plain')); };
logo.onchange = () => { if (logo.files[0]) pratinjau.src = URL.createObjectURL(logo.files[0]); };
document.getElementById('form').addEventListener('submit', () => isi.value = editor.innerHTML);
</script>
@endpush
