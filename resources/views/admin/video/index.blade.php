@extends('admin.layout')
@section('judul', 'Video')
@push('gaya')<link rel="stylesheet" href="{{ asset('assets/css/beranda-tengah.css') }}">@endpush
@section('isi')
@if (session('ok'))<p class="pesan">{{ session('ok') }}</p>@endif
@if ($errors->any())<p class="pesan salah">{{ implode(' ', $errors->all()) }}</p>@endif
<div class="grid-admin">
    <a class="kotak-tambah" href="{{ route('admin.video.create') }}" aria-label="Tambah video">⊞</a>
    @foreach ($videos as $v)
        <div class="vcard">
            <div class="vcard__foto"><img src="{{ $v->thumbnail }}" alt=""></div>
            <a class="vcard__pil" href="{{ route('admin.video.edit', $v) }}" aria-label="Edit">✎</a>
            <span class="vcard__judul">{{ $v->judul }}</span>
            <span class="vcard__tgl">Sumbawa, {{ $v->created_at->locale('id')->translatedFormat('j F Y') }}</span>
            <span class="vcard__isi">{{ $v->deskripsi }}</span>
            <button type="button" class="vcard__tonton" data-yt="{{ $v->youtube_id }}" data-judul="{{ $v->judul }}">
                <span>TONTON SEKARANG</span>
                <img src="{{ asset('assets/images/ikon/putar.svg') }}" alt="">
            </button>
        </div>
    @endforeach
</div>
{{-- Popup pemutar video (YouTube) --}}
<div class="vpop" id="vpop" hidden>
    <div class="vpop__bar">
        <span class="vpop__judul" id="vpop-judul"></span>
        <button type="button" class="vpop__tutup" id="vpop-tutup" aria-label="Tutup">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round"><path d="M4 4l12 12M16 4L4 16"/></svg>
        </button>
    </div>
    <div class="vpop__layar"><iframe id="vpop-frame" title="Pemutar video" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe></div>
</div>
@endsection
@push('skrip')<script src="{{ asset('assets/js/video.js') }}"></script>@endpush
