@extends('admin.layout')
@section('judul', $status === 'draft' ? 'Draft Artikel' : 'Artikel')
@section('isi')
@php $balik = $arah === 'asc' ? 'desc' : 'asc'; @endphp
<div class="lembar data">
    @if ($status === 'draft')@include('admin.partials.slider-draft', ['aktif' => 'artikel'])@endif
    @if (session('ok'))<p class="pesan">{{ session('ok') }}</p>@endif
    @if ($status === 'terbit')<a class="tambah" href="{{ route('admin.artikel.create') }}">⊕ Tambah Data</a>@endif
    <form method="GET" class="tabel__alat">
        <label>Show <select name="per" onchange="this.form.submit()">
            @foreach ([10, 25, 50] as $n)<option @selected($per === $n)>{{ $n }}</option>@endforeach
        </select> entries</label>
        <label>Search: <input type="search" name="cari" value="{{ $cari }}"></label>
    </form>
    <table>
        <tr>
            <th>No.</th>
            <th><a href="{{ request()->fullUrlWithQuery(['urut' => 'judul', 'arah' => $balik]) }}">Judul ⇅</a></th>
            <th>Kategori</th>
            @if ($status === 'terbit')<th>Penulis</th>@endif
            <th><a href="{{ request()->fullUrlWithQuery(['urut' => 'created_at', 'arah' => $balik]) }}">Date ⇅</a></th>
            <th></th>
        </tr>
        @forelse ($artikels as $a)
            <tr>
                <td>{{ $artikels->firstItem() + $loop->index }}</td>
                <td>{{ $a->judul }}</td>
                <td class="biru">{{ $a->kategori?->nama ?? '-' }}</td>
                @if ($status === 'terbit')<td>{{ $a->penulis?->name ?? 'Admin' }}</td>@endif
                <td>{{ ($a->tayang_pada ?? $a->created_at)->format('Y-m-d') }}</td>
                <td>
                    <details class="aksi" name="aksi">
                        <summary>Aksi ▾</summary>
                        <div>
                            <a href="{{ route('admin.artikel.edit', $a) }}">{{ $status === 'draft' ? 'Lanjut' : 'Edit' }}</a>
                            <form method="POST" action="{{ route('admin.artikel.destroy', $a) }}" onsubmit="return confirm('Hapus artikel ini?')">
                                @csrf @method('DELETE')
                                <button>Hapus</button>
                            </form>
                        </div>
                    </details>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada data.</td></tr>
        @endforelse
    </table>
    <div class="halaman">
        <span>Showing {{ $artikels->firstItem() ?? 0 }} to {{ $artikels->lastItem() ?? 0 }} of {{ $artikels->total() }} entries</span>
        <span class="nomor">
            @if ($artikels->previousPageUrl())<a href="{{ $artikels->previousPageUrl() }}">Previous</a>@endif
            @for ($i = 1; $i <= $artikels->lastPage(); $i++)
                <a href="{{ $artikels->url($i) }}" class="{{ $i === $artikels->currentPage() ? 'on' : '' }}">{{ $i }}</a>
            @endfor
            @if ($artikels->nextPageUrl())<a href="{{ $artikels->nextPageUrl() }}">Next</a>@endif
        </span>
    </div>
</div>
@endsection
