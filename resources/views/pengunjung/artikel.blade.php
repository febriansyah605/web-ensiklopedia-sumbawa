@extends('layouts.pengunjung')
@section('judul', $artikel->judul)
@section('menu_aktif', $artikel->kategori?->slug)
@push('gaya')<link rel="stylesheet" href="{{ asset('assets/css/halaman.css') }}">@endpush
@section('isi')
@include('partials.kepala', ['judul' => 'ARTIKEL KEBUDAYAAN', 'uraian' => 'Halaman ini berisi sekumpulan artikel lokal seputar kebudayaan, adat, dan tradisi masyarakat Sumbawa yang dirangkum dalam Ensiklopedia Kebudayaan Sumbawa.'])
<article class="wadah art">@include('partials.artikel-isi', ['a' => $artikel])</article>
@endsection
@push('skrip')
<script src="{{ asset('assets/js/artikel.js') }}"></script>
<script>window.KUNJUNGAN_URL = @json(route('kunjungan.catat', $artikel->slug));</script>
<script src="{{ asset('assets/js/kunjungan.js') }}"></script>
@endpush
