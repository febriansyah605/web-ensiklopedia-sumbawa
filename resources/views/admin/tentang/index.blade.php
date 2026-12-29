@extends('admin.layout')
@section('judul', 'Tentang')
@push('gaya')<link rel="stylesheet" href="{{ asset('assets/css/halaman.css') }}">@endpush
@section('isi')
@if (session('ok'))<p class="pesan">{{ session('ok') }}</p>@endif
@if ($errors->any())<p class="pesan salah">{{ implode(' ', $errors->all()) }}</p>@endif
<a class="t-edit" href="{{ route('admin.tentang.edit') }}">✎ EDIT</a>
<div class="sambut">
    <img src="{{ $logo }}" alt="Logo">
    {!! $isi !!}
</div>
@endsection
