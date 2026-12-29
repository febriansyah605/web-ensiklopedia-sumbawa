<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $tour->nama_tempat }} - Visual 360°</title>
    <link rel="stylesheet" href="{{ asset('assets/vendor/pannellum/pannellum.css') }}">
    <style>
        html, body { margin: 0; height: 100%; background: #000; overflow: hidden; font-family: Arial, sans-serif; }
        #panorama { position: fixed; inset: 0; }
        .tutup { position: fixed; z-index: 10; right: 16px; top: max(16px, env(safe-area-inset-top)); width: 44px; height: 44px; border-radius: 50%; border: 0;
            background: rgba(41, 31, 22, .75); color: #fff; font-size: 24px; line-height: 44px; text-align: center; text-decoration: none; cursor: pointer; }
        .tutup:hover { background: #b88b34; }
        .judul { position: fixed; z-index: 10; left: 48px; top: max(16px, env(safe-area-inset-top)); height: 44px; line-height: 44px; color: #fff; font-size: 15px; text-shadow: 0 1px 4px #000; }
    </style>
</head>
<body>
    <a class="tutup" href="{{ route('beranda') }}#visual360" aria-label="Tutup" onclick="if (document.referrer.indexOf(location.host) > -1) { history.back(); return false; }">✕</a>
    <span class="judul">{{ $tour->nama_tempat }}</span>
    <div id="panorama"></div>
    <script src="{{ asset('assets/vendor/pannellum/pannellum.js') }}"></script>
    <script>pannellum.viewer('panorama', @json($konfig));</script>
</body>
</html>
