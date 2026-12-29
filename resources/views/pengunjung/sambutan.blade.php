@extends('layouts.pengunjung')
@section('judul', 'Kata Sambutan')
@push('gaya')<link rel="stylesheet" href="{{ asset('assets/css/halaman.css') }}">@endpush
@section('isi')
@include('partials.kepala', ['judul' => 'KATA SAMBUTAN', 'uraian' => 'Halaman ini berisi kata sambutan mengenai latar belakang, perjalanan pengembangan, serta dukungan berbagai pihak dalam mewujudkan Ensiklopedia Kebudayaan Sumbawa.'])
<div class="wadah sambut">
    <img src="{{ $foto }}" alt="Lambang Ensiklopedia">
    @if ($teks && $teks !== strip_tags($teks))
        {!! $teks !!}
    @elseif ($teks)
        @foreach (preg_split('/\R+/', trim($teks)) as $p)<p>{{ $p }}</p>@endforeach
    @else
        @include('partials.sambutan-desain')
    @endif
</div>
@endsection
