<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>@yield('judul') - Panel Admin</title>
    <link rel="stylesheet" href="{{ asset('assets/css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/components.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin-editor.css') }}">
    @stack('gaya')
    <link rel="stylesheet" href="{{ asset('assets/css/responsif.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/responsif-admin.css') }}">
</head>
<body>
<header class="navbar">
    <nav class="navbar__inner">
        <a class="navbar__logo" href="{{ route('dashboard') }}">
            <span class="navbar__logo-bg"></span>
            <span class="navbar__logo-isi">
                <span class="navbar__logo-uts"><img src="{{ asset('assets/images/logo/logo-uts.png') }}" alt=""></span>
                <span class="navbar__logo-sumbawa"><img src="{{ asset('assets/images/logo/logo-sumbawa.png') }}" alt=""></span>
            </span>
        </a>
        <a class="navbar__judul" href="{{ route('dashboard') }}"><strong>Ensiklopedia</strong><span>kebudayaan sumbawa</span></a>
        <div class="amenu">
            @foreach (['dashboard' => 'BERANDA', 'admin.artikel' => 'ARTIKEL', 'admin.video' => 'VIDEO', 'admin.tour' => 'VIRTUAL TOUR', 'admin.draft' => 'DRAFT', 'admin.tentang' => 'TENTANG'] as $r => $label)
                <a href="{{ route($r) }}" class="{{ request()->routeIs($r, "$r.*") ? 'on' : '' }}">{{ $label }}</a>
            @endforeach
        </div>
        <form class="keluar" method="POST" action="{{ route('admin.keluar') }}">
            @csrf
            <button aria-label="Keluar"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M9 4H4v16h5M16 8l4 4-4 4M20 12H9"/></svg></button>
        </form>
    </nav>
</header>
<div class="akepala">
    <h1>PANEL ADMIN</h1>
    <p>Pusat pengelolaan data kebudayaan, pemantauan statistik kunjungan, dan administrasi konten resmi Ensiklopedia Kebudayaan Sumbawa.</p>
</div>
<main class="awadah">@yield('isi')</main>
<footer class="akaki">Hak Cipta ©2026 Ensiklopedia Kebudayaan Sumbawa</footer>
<script src="{{ asset('assets/js/navbar.js') }}"></script>
<script src="{{ asset('assets/js/responsif.js') }}"></script>
<script src="{{ asset('assets/js/admin-editor.js') }}"></script>
@stack('skrip')
</body>
</html>
