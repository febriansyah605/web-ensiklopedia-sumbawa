@extends('admin.layout')
@section('judul', 'Virtual Tour')
@push('gaya')
<link rel="stylesheet" href="{{ asset('assets/vendor/pannellum/pannellum.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/tour-editor.css') }}">
@endpush
@section('isi')
<div class="te" id="te" data-awal='@json($data)' data-token="{{ csrf_token() }}"
     data-media="{{ route('admin.tour.media') }}" data-simpan="{{ route('admin.tour.simpan') }}" data-scene="{{ url('adminpanel/tour/scene') }}">
    <div class="te__kiri" id="te-kanvas">
        <div class="te__ctl">
            <div class="te__zoom">
                <button type="button" id="te-plus" aria-label="Perbesar">+</button>
                <button type="button" id="te-min" aria-label="Perkecil">−</button>
            </div>
            <button type="button" id="te-komp" class="te__komp" aria-label="Arah utara">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#291e17" stroke-width="1.8"><circle cx="12" cy="12" r="9.5"/><g id="te-jarum"><path d="M15.5 8.5l-2 5-5 2 2-5z" fill="#291e17" stroke="none"/></g></svg>
            </button>
        </div>
        <div id="te-pano"></div>
        <div class="te__ph" id="te-ph"><b>[gambar]</b><span>Seret gambar dari media pool ke sini</span></div>
        <div class="te__bar">
            <div class="te__pil">
                <button type="button" id="te-hs">+ HOTSPOT</button>
                <button type="button" id="te-ed" class="on">EDIT</button>
            </div>
            <button type="button" id="te-mata" aria-label="Pratinjau"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="#291e17" stroke-width="2"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg></button>
        </div>
    </div>
    <aside class="te__kanan">
        <div class="te__aksi">
            <button type="button" id="te-draft">DRAFT</button>
            <button type="button" id="te-unggah">UNGGAH</button>
        </div>
        <input id="te-nama" maxlength="100" placeholder="masukan nama projek 360°" value="{{ $data['nama'] }}">
        <div class="te__alat">
            <label class="te__add">+ Add 360° Scene<input type="file" id="te-file" accept="image/*" multiple hidden></label>
            <button type="button" id="te-view" class="te__sw" aria-label="Ganti tampilan"><span></span>
                <svg class="i1" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#291e17" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="1.6"/><path d="M21 16l-5-5-9 10"/></svg>
                <svg class="i2" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#291e17" stroke-width="2"><path d="M8 6h13M8 12h13M8 18h13M3.5 6h.01M3.5 12h.01M3.5 18h.01"/></svg></button>
            <button type="button" id="te-hapus" aria-label="Hapus media terpilih"><svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="#c0392b" stroke-width="2"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg></button>
        </div>
        <div class="te__pool" id="te-pool"></div>
    </aside>
</div>
<div class="te-modal" id="te-modal" hidden></div>
@endsection
@push('skrip')
<script src="{{ asset('assets/vendor/pannellum/pannellum.js') }}"></script>
<script src="{{ asset('assets/js/tour-editor.js') }}"></script>
@endpush
