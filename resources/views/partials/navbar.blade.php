{{--
  Variabel yang dibaca (semuanya opsional supaya fondasi bisa dilihat dulu):
  $menuAktif : kunci menu yang menyala, mis. 'beranda' atau 'kuliner-lokal'
  $dropdown  : ['kuliner-lokal' => [['judul' => 'Pelu Lenga', 'url' => '...'], ...], ...]
  $tautan    : ['bahasa' => 'url artikel'] untuk menu bertipe link selain Beranda
--}}
@php
    $menuAktif = $menuAktif ?? '';
    $__menu    = \App\Support\MenuNavbar::data();
    $dropdown  = $dropdown ?? $__menu['dropdown'];
    $tautan    = $tautan ?? $__menu['tautan'];
@endphp
<header class="navbar">
    <nav class="navbar__inner" aria-label="Navigasi utama">

        <a class="navbar__logo" href="{{ url('/') }}" aria-label="Ke Beranda">
            <span class="navbar__logo-bg"></span>
            <span class="navbar__logo-isi">
                <span class="navbar__logo-uts"><img src="{{ asset('assets/images/logo/logo-uts.png') }}" alt="Logo UTS"></span>
                <span class="navbar__logo-sumbawa"><img src="{{ asset('assets/images/logo/logo-sumbawa.png') }}" alt="Lambang Sumbawa"></span>
            </span>
        </a>

        <a class="navbar__judul" href="{{ url('/') }}">
            <strong>Ensiklopedia</strong>
            <span>kebudayaan sumbawa</span>
        </a>

        @foreach (config('navbar.menu') as $m)
            @php
                $aktif = $menuAktif === $m['kunci'];
                $isi   = $dropdown[$m['kunci']] ?? [];
                $href  = $m['kunci'] === 'beranda' ? url('/') : ($tautan[$m['kunci']] ?? '#');
            @endphp
            <div class="nav-item {{ $aktif ? 'is-aktif' : '' }}"
                 style="left: {{ $m['left'] }}%; width: {{ $m['width'] }}%;">
                @if ($m['tipe'] === 'dropdown')
                    <div class="nav-item__anchor">
                        <button type="button" class="nav-item__btn" aria-haspopup="true" aria-expanded="false">{{ $m['label'] }}</button>
                        <ul class="nav-dropdown {{ !empty($m['kanan']) ? 'nav-dropdown--kanan' : '' }}">
                            @forelse ($isi as $a)
                                <li><a href="{{ $a['url'] }}">{{ $a['judul'] }}</a></li>
                            @empty
                                <li><span class="nav-dropdown__kosong">Belum ada artikel</span></li>
                            @endforelse
                        </ul>
                    </div>
                @else
                    <a class="nav-item__btn" href="{{ $href }}">{{ $m['label'] }}</a>
                @endif
            </div>
        @endforeach

        <div class="navbar__bahasa" aria-label="Bahasa">
            <div class="navbar__bahasa-garis"></div>
            <div class="navbar__bahasa-pil"></div>
            <button type="button" class="is-id" aria-pressed="true">ID</button>
            <button type="button" class="is-en" aria-pressed="false">EN</button>
        </div>

    </nav>
</header>
