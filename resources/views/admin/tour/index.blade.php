@extends('admin.layout')
@section('judul', $status === 'draft' ? 'Draft Virtual Tour' : 'Virtual Tour')
@section('isi')
@php $balik = $arah === 'asc' ? 'desc' : 'asc'; @endphp
<div class="lembar data">
    @if ($status === 'draft')@include('admin.partials.slider-draft', ['aktif' => 'tour'])@endif
    @if (session('ok'))<p class="pesan">{{ session('ok') }}</p>@endif
    @if ($status === 'terbit')<a class="tambah" href="{{ route('admin.tour.create') }}">⊕ Tambah Data</a>@endif
    <form method="GET" class="tabel__alat">
        @if ($status === 'draft')<input type="hidden" name="jenis" value="tour">@endif
        <label>Show <select name="per" onchange="this.form.submit()">
            @foreach ([10, 25, 50] as $n)<option @selected($per === $n)>{{ $n }}</option>@endforeach
        </select> entries</label>
        <label>Search: <input type="search" name="cari" value="{{ $cari }}"></label>
    </form>
    <table>
        <tr>
            <th>No.</th>
            <th><a href="{{ request()->fullUrlWithQuery(['urut' => 'nama_tempat', 'arah' => $balik]) }}">Judul ⇅</a></th>
            <th>Kategori</th>
            <th><a href="{{ request()->fullUrlWithQuery(['urut' => 'created_at', 'arah' => $balik]) }}">Date ⇅</a></th>
            <th></th>
        </tr>
        @forelse ($tours as $t)
            <tr>
                <td>{{ $tours->firstItem() + $loop->index }}</td>
                <td>{{ $t->nama_tempat }}</td>
                <td class="biru">Visual 360°</td>
                <td>{{ $t->created_at?->format('Y-m-d') }}</td>
                <td>
                    <details class="aksi" name="aksi">
                        <summary>Aksi ▾</summary>
                        <div>
                            <a href="{{ route('admin.tour.edit', $t) }}">{{ $status === 'draft' ? 'Lanjut' : 'Edit' }}</a>
                            <form method="POST" action="{{ route('admin.tour.hapus', $t) }}" onsubmit="return confirm('Hapus visual 360° ini?')">
                                @csrf @method('DELETE')
                                <button>Hapus</button>
                            </form>
                        </div>
                    </details>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Belum ada data.</td></tr>
        @endforelse
    </table>
    <div class="halaman">
        <span>Showing {{ $tours->firstItem() ?? 0 }} to {{ $tours->lastItem() ?? 0 }} of {{ $tours->total() }} entries</span>
        <span class="nomor">
            @if ($tours->previousPageUrl())<a href="{{ $tours->previousPageUrl() }}">Previous</a>@endif
            @for ($i = 1; $i <= $tours->lastPage(); $i++)
                <a href="{{ $tours->url($i) }}" class="{{ $i === $tours->currentPage() ? 'on' : '' }}">{{ $i }}</a>
            @endfor
            @if ($tours->nextPageUrl())<a href="{{ $tours->nextPageUrl() }}">Next</a>@endif
        </span>
    </div>
</div>
@endsection
