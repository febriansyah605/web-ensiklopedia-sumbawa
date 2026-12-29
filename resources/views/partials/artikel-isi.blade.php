@php
    $isi = (string) $a->isi;
    $gambar = $a->gambar ? asset('storage/' . $a->gambar) : asset('assets/images/artikel/contoh-' . ($a->id % 3 + 1) . '.jpg');
@endphp
<div class="art__atas">
    <h2>{{ $a->judul }}</h2>
    <button type="button" class="art__bagi" data-url="{{ url('/artikel/' . $a->slug) }}" aria-label="Bagikan">
        <img src="{{ asset('assets/images/ikon/bagikan.svg') }}" alt="">
    </button>
</div>
<p class="art__tayang"><b>Tayang:</b> {{ ($a->tayang_pada ?? $a->created_at)->locale('id')->translatedFormat('l, d F Y H:i') }}</p>
<img class="art__gambar" src="{{ $gambar }}" alt="{{ $a->judul }}" loading="lazy">
<div class="art__isi">
    @if ($isi === strip_tags($isi))
        {!! nl2br(e($isi)) !!}
    @else
        {!! strip_tags($isi, '<p><br><b><strong><i><em><u><ul><ol><li>') !!}
    @endif
</div>
@if ($a->sumber)
    <p class="art__sumber"><b>Sumber:</b> {{ $a->sumber }}</p>
@endif
