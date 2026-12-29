@extends('admin.layout')
@section('judul', 'Virtual Tour')
@section('isi')
@if (session('ok'))<p class="pesan">{{ session('ok') }}</p>@endif
@if ($errors->any())<p class="pesan salah">{{ implode(' ', $errors->all()) }}</p>@endif
<div class="grid-tour">
    @forelse ($tours as $t)
        <figure>
            <img src="{{ $t->gambar_url }}" alt="{{ $t->nama_tempat }}" title="{{ $t->nama_tempat }}">
            <details class="aksi" name="aksi">
                <summary aria-label="Menu">⋮</summary>
                <div>
                    <form method="POST" action="{{ route('admin.tour.hapus', $t) }}" onsubmit="return confirm('Hapus visual 360° ini?')">
                        @csrf @method('DELETE')
                        <button>Hapus</button>
                    </form>
                </div>
            </details>
        </figure>
    @empty
        <p>Belum ada Visual 360°.</p>
    @endforelse
</div>
@endsection
