@extends('layouts.pengunjung')
@section('judul', 'Artikel Kebudayaan')
@push('gaya')<link rel="stylesheet" href="{{ asset('assets/css/halaman.css') }}">@endpush
@section('isi')
@include('partials.kepala', ['judul' => 'ARTIKEL KEBUDAYAAN', 'uraian' => 'Halaman ini berisi sekumpulan artikel lokal seputar kebudayaan, adat, dan tradisi masyarakat Sumbawa yang dirangkum dalam Ensiklopedia Kebudayaan Sumbawa.'])
@forelse ($artikels as $i => $a)
    <article class="wadah art daftar-item" @if($i >= 3) hidden @endif>@include('partials.artikel-isi', ['a' => $a])</article>
    @if ($i === 0 && $artikels->count() > 1)
        <div class="terkait"><span>ARTIKEL TERKAIT</span></div>
    @endif
@empty
    <p class="wadah art">Belum ada artikel.</p>
@endforelse
@if ($artikels->count() > 3)
    <button type="button" class="lagi" id="lagi">LIHAT LEBIH BANYAK</button>
@endif
@endsection
@push('skrip')<script src="{{ asset('assets/js/artikel.js') }}"></script>@endpush
