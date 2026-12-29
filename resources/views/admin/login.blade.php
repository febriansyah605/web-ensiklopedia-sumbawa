<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><title>Login Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('assets/css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">
</head>
<body class="lg">
    <section class="lg__kiri">
        <span class="lg__emas"></span>
        <h1>PANEL ADMIN</h1>
        <p>ENSIKLOPEDIA KEBUDAYAAN SUMBAWA</p>
        <div class="lg__garis"><i></i><b>✦</b><i></i></div>
        <div class="lg__foto">
            @foreach ([1, 2, 3] as $i)<img src="{{ asset("assets/images/admin/login-$i.jpg") }}" alt="">@endforeach
        </div>
        <small>Hak Cipta ©2026 Ensiklopedia Kebudayaan Sumbawa</small>
    </section>
    <form class="lg__form" method="POST" action="{{ route('admin.masuk') }}">
        @csrf
        <h2>LOGIN ADMIN</h2>
        <label class="lg__isian">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#1e1e1e" stroke-width="2"><circle cx="12" cy="7" r="4"/><path d="M5 21a7 7 0 0114 0"/></svg>
            <input name="username" value="{{ old('username') }}" placeholder="USERNAME" required autofocus>
        </label>
        <label class="lg__isian lg__isian--bawah">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#1e1e1e" stroke-width="2"><rect x="5" y="11" width="14" height="10" rx="3"/><path d="M8 11V7a4 4 0 018 0v4"/></svg>
            <input type="password" name="password" id="sandi" placeholder="PASSWORD" required>
            <button type="button" id="mata" aria-label="Tampilkan password">
                <svg class="tutup" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#8d8a86" stroke-width="2"><path d="M3 3l18 18M10.6 5.1A10 10 0 0112 5c6 0 10 7 10 7a17 17 0 01-3.2 4M6.5 6.6C3.9 8.4 2 12 2 12s4 7 10 7c1.7 0 3.2-.4 4.5-1.1M9.9 9.9a3 3 0 004.2 4.2"/></svg>
                <svg class="buka" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#8d8a86" stroke-width="2"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
        </label>
        <button class="lg__masuk">MASUK</button>
        @error('username')<p class="lg__salah">{{ $message }}</p>@enderror
    </form>
    <script>mata.onclick = () => { const t = sandi.type === 'password'; sandi.type = t ? 'text' : 'password'; mata.classList.toggle('lihat', t); };</script>
</body>
</html>
