<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Ensiklopedia Kebudayaan Sumbawa')</title>

    <link rel="stylesheet" href="{{ asset('assets/css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/components.css') }}">
    @stack('gaya')
    <link rel="stylesheet" href="{{ asset('assets/css/responsif.css') }}">
</head>
<body>
    {{-- @section('menu_aktif', 'sejarah') di tiap halaman menentukan menu yang menyala --}}
    @include('partials.navbar', ['menuAktif' => trim($__env->yieldContent('menu_aktif'))])

    <main>
        @yield('isi')
    </main>

    @include('partials.footer')

    <script src="{{ asset('assets/js/navbar.js') }}"></script>
    <script src="{{ asset('assets/js/responsif.js') }}"></script>
    <script src="{{ asset('assets/js/bahasa.js') }}"></script>
    @stack('skrip')
</body>
</html>
