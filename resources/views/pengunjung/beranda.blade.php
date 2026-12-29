@extends('layouts.pengunjung')

@section('judul', 'Beranda - Ensiklopedia Kebudayaan Sumbawa')
@section('menu_aktif', 'beranda')

@push('gaya')
    <link rel="stylesheet" href="{{ asset('assets/css/beranda.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/beranda-tengah.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/beranda-visual.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/responsif-beranda.css') }}">
@endpush

@section('isi')
{{-- Semua koordinat di bawah disalin dari desain Figma (lebar 1512px); "top" = posisi di desain dikurangi 91px tinggi navbar. --}}
<section class="b-atas">
    <div class="b-atas__stage">

        {{-- HERO --}}
        <div class="hero">
            <div class="hero__abu"></div>
            <div class="hero__gambar">
                @forelse ($slides as $i => $url)
                    <img class="hero__slide {{ $i === 0 ? 'is-on' : '' }}" src="{{ $url }}" alt="">
                @empty
                    <img class="hero__default" src="{{ asset('assets/images/hero/hero-default.png') }}" alt="">
                @endforelse
            </div>
            <div class="hero__gelap"></div>

            <span class="hero__sapa">SELAMAT DATANG DI</span>
            <h1 class="hero__judul">Portal Ensiklopedia<br>Kebudayaan Sumbawa</h1>

            <div class="hero__hias">
                <span class="hero__hias-garis" style="left:0"></span>
                <span class="hero__hias-bintang">✦</span>
                <span class="hero__hias-garis" style="left:118px"></span>
            </div>

            <p class="hero__tagline">
                <strong>Literasi Budaya Amankan Sejarah</strong><br>
                <span>Membangun literasi budaya sebagai langkah menjaga warisan, merawat identitas, dan memastikan sejarah tetap hidup bagi generasi mendatang.</span>
            </p>

            <a class="hero__tombol hero__tombol--emas" href="{{ url('/artikel') }}">
                <span>JELAJAHI ARTIKEL</span>
                <img src="{{ asset('assets/images/ikon/panah-tombol-emas.svg') }}" alt="">
            </a>
            <a class="hero__tombol hero__tombol--putih" href="{{ url('/kata-sambutan') }}">
                <span>KATA SAMBUTAN</span>
                <img src="{{ asset('assets/images/ikon/panah-tombol-putih.svg') }}" alt="">
            </a>
        </div>

        {{-- 3 PINTASAN --}}
        <div class="pintasan"></div>
        <div class="pintasan__isi">
            <span class="pintasan__garis" style="left:579px"></span>
            <span class="pintasan__garis" style="left:934px"></span>

            <a class="pintasan__item" href="#artikel" style="left:264px">
                <span class="pintasan__lingkar pintasan__lingkar--krem"></span>
                <span class="pintasan__ikon" style="left:6px;top:8px"><img src="{{ asset('assets/images/ikon/ikon-artikel.svg') }}" alt="" style="left:4%;top:8.1%;width:92.1%;height:83.8%"></span>
                <strong>Artikel Kebudayaan</strong>
                <em>Jelajahi beragam artikel informatif yang mengungkap kekayaan budaya, tradisi, dan sejarah warisan leluhur.</em>
            </a>
            <a class="pintasan__item" href="#video" style="left:619px">
                <span class="pintasan__ikon" style="left:6px;top:6px"><img src="{{ asset('assets/images/ikon/ikon-video.svg') }}" alt="" style="left:4%;top:4%;width:92.1%;height:92.1%"></span>
                <span class="pintasan__lingkar pintasan__lingkar--emas"></span>
                <strong>Video Kebudayaan</strong>
                <em>Saksikan kisah dan keunikan budaya melalui tayangan visual yang menarik dan edukatif.</em>
            </a>
            <a class="pintasan__item" href="#visual360" style="left:974px">
                <span class="pintasan__lingkar pintasan__lingkar--emas"></span>
                <span class="pintasan__ikon" style="left:6px;top:6px"><img src="{{ asset('assets/images/ikon/ikon-360.svg') }}" alt="" style="left:4%;top:4%;width:92.1%;height:92.1%"></span>
                <strong>Visual 360°</strong>
                <em style="top:26px">Jelajahi peninggalan sejarah dan warisan budaya secara interaktif melalui pengalaman visual 360°</em>
            </a>
        </div>

        {{-- KATA SAMBUTAN --}}
        <span class="sambutan__label">KATA SAMBUTAN</span>
        <h2 class="sambutan__judul">Perancang Ensiklopedia Kebudayaan Sumbawa</h2>
        <div class="sambutan__teks">
            @foreach ($sambutan as $i => $baris)
                @if ($i === 0)<strong>{{ $baris }}</strong><br>@else{{ $baris }}<br>@endif
            @endforeach
        </div>
        <a class="sambutan__tombol" href="{{ url('/kata-sambutan') }}">
            <span>SELENGKAPNYA</span>
            <img src="{{ asset('assets/images/ikon/panah-selengkapnya.svg') }}" alt="">
        </a>
        <div class="sambutan__wadah">
            <div class="sambutan__kotak"></div>
            <div class="sambutan__foto"><img src="{{ $fotoSambutan }}" alt="Foto Kata Sambutan"></div>
        </div>

        <div class="b-atas__pita"></div>
    </div>
</section>

{{-- ARTIKEL + VIDEO: koordinat dari desain Figma, "top" = posisi di desain dikurangi 1866px --}}
<section class="b-tengah">
    <div class="b-tengah__stage">

        <div class="b-artikel">
        <div class="kain"><img src="{{ asset('assets/images/kain/kain-artikel.webp') }}" alt=""></div>

        <span id="artikel" class="jangkar" style="top:0"></span>
        <span class="judul-label" style="left:137px;top:26px">SIARAN</span>
        <h2 class="judul-besar" style="left:136px;top:57px">Artikel Kebudayaan</h2>
        <a class="link-lengkap" style="left:1131px;top:51px;width:255.5px" href="{{ url('/artikel') }}">
            <span>ARTIKEL SELENGKAPNYA</span>
            <img src="{{ asset('assets/images/ikon/panah-emas.svg') }}" alt="" style="left:247px">
        </a>

        <div class="b-artikel__kartu">
        @foreach ($artikelTerbaru as $i => $a)
            @php
                $x = [137, 558, 980][$i];
                $boxTop = [173, 175, 173][$i];
                $imgTop = [173, 172, 172][$i];
                $tgl = ($a->tayang_pada ?? $a->created_at)->locale('id')->translatedFormat('d F Y');
                $ringkas = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $a->isi)))), 300);
            @endphp
            <a class="acard" href="{{ url('/artikel/' . $a->slug) }}" style="left:{{ $x }}px">
                <span class="acard__kotak" style="top:{{ $boxTop }}px"></span>
                <span class="acard__gambar" style="top:{{ $imgTop }}px">
                    @if ($a->gambar)
                        <img class="acard__foto" src="{{ asset('storage/' . $a->gambar) }}" alt="">
                    @else
                        <img class="acard__foto acard__foto--{{ $i + 1 }}" src="{{ asset('assets/images/artikel/contoh-' . ($i + 1) . '.jpg') }}" alt="">
                    @endif
                </span>
                <span class="acard__tgl">{{ $tgl }}</span>
                <span class="acard__judul">{{ $a->judul }}</span>
                <span class="acard__ringkas">{{ $ringkas }}</span>
                <span class="acard__baca">BACA SELENGKAPNYA</span>
                <img class="acard__panah" src="{{ asset('assets/images/ikon/panah-emas.svg') }}" alt="">
            </a>
        @endforeach
        </div>

        </div>{{-- /b-artikel --}}

        <span id="video" class="jangkar" style="top:880px"></span>
        <span class="judul-label" style="left:137px;top:927px"><b>DOKUMENTASI VIDEO</b></span>
        <h2 class="judul-besar" style="left:136px;top:958px">Cagar Budaya</h2>
        <a class="link-lengkap" style="left:1153px;top:976px;width:222px" href="{{ url('/video') }}">
            <span>VIDEO SELENGKAPNYA</span>
            <img src="{{ asset('assets/images/ikon/panah-emas.svg') }}" alt="" style="left:214px">
        </a>

        @foreach ($videos as $i => $v)
            @php $vx = [137, 455, 772, 1090][$i]; @endphp
            <div class="vcard" style="left:{{ $vx }}px">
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
        @endforeach

    </div>
</section>

{{-- VISUAL 360° + MEDIA PARTNER: koordinat desain Figma, "top" = posisi di desain dikurangi 3667px --}}
<section class="b-visual">
    <div class="b-visual__pita-gelap"></div>
    <div class="b-visual__stage">
        <p class="vt-pengantar">Dari denyut tradisi di tengah masyarakat hingga ruang-ruang bersejarah di seluruh penjuru Sumbawa, setiap kisah menyimpan nilai luhur dan kearifan lokal yang patut dijaga, dipelajari, serta diteruskan bersama lintas generasi.</p>

        <div class="vt-kain"><img src="{{ asset('assets/images/kain/kain-visual.webp') }}" alt=""></div>
        <span id="visual360" class="jangkar" style="top:150px"></span>
        <h2 class="vt-judul">Visual 360° Cagar Budaya</h2>

        <div class="vt-window {{ $visuals->count() < 3 ? 'is-pendek' : '' }}">
            <div class="vt-track">
                @foreach ($visuals as $t)
                    <a class="vt-card" href="{{ $t->url ?: '#' }}" @if(str_starts_with((string) $t->url, 'http')) target="_blank" rel="noopener" @endif>
                        <span class="vt-card__bingkai">
                            <img class="vt-card__foto" src="{{ $t->gambar_url }}" alt="{{ $t->nama_tempat }}" draggable="false">
                            <span class="vt-card__gelap"></span>
                            <span class="vt-card__info">
                                <img src="{{ asset('assets/images/ikon/ikon-360-putih.png') }}" alt="">
                                <b>{{ $t->nama_tempat }}</b>
                            </span>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>

        @if ($visuals->count() > 3)
            <button type="button" class="vt-panah vt-panah--kiri" aria-label="Sebelumnya"><img src="{{ asset('assets/images/ikon/panah-bulat.svg') }}" alt=""></button>
            <button type="button" class="vt-panah vt-panah--kanan" aria-label="Berikutnya"><img src="{{ asset('assets/images/ikon/panah-bulat.svg') }}" alt=""></button>
            <div class="vt-titik"></div>
        @endif

        <p class="vt-uraian">Jelajahi berbagai situs cagar budaya di Kabupaten Sumbawa secara lebih dekat melalui tampilan panorama 360 derajat. Fitur ini menghadirkan pengalaman menelusuri detail arsitektur, tata ruang, serta suasana bangunan bersejarah dan situs cagar budaya lainnya seolah berada langsung di lokasi, sehingga warisan budaya Sumbawa dapat dipahami dan diapresiasi dengan lebih nyata.</p>

        <div class="vt-pita"></div>

        <h2 class="mp-judul">media partner</h2>
        <p class="mp-uraian">Kolaborasi lintas institusi dalam mendukung dokumentasi digital serta pelestarian warisan kebudayaan Kabupaten Sumbawa.</p>

        <img class="mp-jabat" src="{{ asset('assets/images/partner/jabat-tangan.png') }}" alt="">
        <div class="mp-card" style="left:304px">
            <span class="mp-card__logo mp-card__logo--1"><img src="{{ asset('assets/images/partner/pemkab-sumbawa.png') }}" alt=""></span>
            <span class="mp-card__nama">Pemkab Sumbawa</span>
        </div>
        <div class="mp-card" style="left:896px">
            <span class="mp-card__logo mp-card__logo--2"><img src="{{ asset('assets/images/partner/uts.png') }}" alt=""></span>
            <span class="mp-card__nama">Univeristas Teknologi Sumbawa</span>
        </div>
    </div>
</section>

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

@push('skrip')
    <script src="{{ asset('assets/js/hero.js') }}"></script>
    <script src="{{ asset('assets/js/video.js') }}"></script>
    <script src="{{ asset('assets/js/visual360.js') }}"></script>
@endpush
