@extends('layouts.pengunjung')
@section('judul', 'Video Kebudayaan')
@push('gaya')
<link rel="stylesheet" href="{{ asset('assets/css/beranda-tengah.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/halaman.css') }}">
@endpush
@section('isi')
@include('partials.kepala', ['judul' => 'VIDEO KEBUDAYAAN', 'uraian' => 'Halaman ini berisi sekumpulan video seputar kebudayaan seperti situs bersejarah serta adat dan tradisi Sumbawa yang dirangkum dalam Ensiklopedia Kebudayaan Sumbawa.'])
<div class="wadah grid-video">
    @forelse ($videos as $v)
            <div class="vcard">
                <div class="vcard__foto"><img src="{{ $v->thumbnail }}" alt="" loading="lazy"></div>
                <span class="vcard__pil"><img src="{{ asset('assets/images/ikon/bagikan.svg') }}" alt=""></span>
                <span class="vcard__judul">{{ $v->judul }}</span>
                <span class="vcard__tgl">Sumbawa, {{ $v->created_at->locale('id')->translatedFormat('j F Y') }}</span>
                <span class="vcard__isi">{{ $v->deskripsi }}</span>
                <button type="button" class="vcard__tonton" data-yt="{{ $v->youtube_id }}" data-judul="{{ $v->judul }}">
                    <span>TONTON SEKARANG</span>
                    <img src="{{ asset('assets/images/ikon/putar.svg') }}" alt="">
                </button>
            </div>
    @empty
        <p>Belum ada video.</p>
    @endforelse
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
