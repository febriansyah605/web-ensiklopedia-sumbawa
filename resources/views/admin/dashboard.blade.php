@extends('admin.layout')
@section('judul', 'Beranda')
@push('gaya')<link rel="stylesheet" href="{{ asset('assets/css/dashboard-grafik.css') }}">@endpush
@section('isi')
<div class="dash">
    <div class="kartu">
        @foreach ($angka as $label => $n)
            <div><b>{{ $n }}</b><span>{{ $label }}</span></div>
        @endforeach
    </div>
    <div class="grafik">
        <h2>KATEGORI POPULER</h2>
        <div class="filter">
            @foreach (['hari', 'minggu', 'bulan', 'tahun'] as $p)<button type="button" data-p="{{ $p }}">{{ strtoupper($p) }}</button>@endforeach
        </div>
        <p>Data kunjungan artikel berdasarkan kategori kebudayaan sebagai bahan pemantauan dan evaluasi minat baca pengunjung secara berkala.</p>
        <div class="plot"><div class="skala" id="skala"></div><div class="batang" id="batang"></div></div>
        <div class="ringkas"><b>RINGKASAN</b><span id="ringkas"></span></div>
    </div>
</div>

<section class="tabel">
    <h2>MASUKAN / KOMENTAR</h2>
    <form method="GET" class="tabel__alat">
        <label>Tampilkan
            <select name="per" onchange="this.form.submit()">
                @foreach ([10, 25, 50] as $n)<option @selected($per === $n)>{{ $n }}</option>@endforeach
            </select> entri</label>
        <label>Cari: <input type="search" name="cari" value="{{ $cari }}"></label>
    </form>
    <table>
        <tr><th>No.</th><th>Komentar</th><th>Tanggal</th><th>Aksi</th></tr>
        @forelse ($komentar as $k)
            <tr>
                <td>{{ $komentar->firstItem() + $loop->index }}</td>
                <td>{{ $k->isi }}</td>
                <td>{{ $k->created_at->locale('id')->translatedFormat('d F Y H:i') }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.komentar.hapus', $k) }}" onsubmit="return confirm('Hapus komentar ini?')">
                        @csrf @method('DELETE')
                        <button class="hapus">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">Belum ada komentar.</td></tr>
        @endforelse
    </table>
    <div class="halaman">
        <span>{{ $komentar->total() }} entri, halaman {{ $komentar->currentPage() }} dari {{ $komentar->lastPage() }}</span>
        <span>
            @if ($komentar->previousPageUrl())<a href="{{ $komentar->previousPageUrl() }}">Sebelumnya</a>@endif
            @if ($komentar->nextPageUrl())<a href="{{ $komentar->nextPageUrl() }}">Berikutnya</a>@endif
        </span>
    </div>
</section>
@endsection
@push('skrip')
<script>
const data = @json($grafik);
function tampil(p) {
    const d = data[p], puncak = Math.max(5, ...d.map(x => x.n)), langkah = [1, 2, 5, 10, 20, 25, 50, 100, 200, 250, 500, 1000, 2000, 5000].find(s => Math.ceil(puncak / s) <= 5) || 10000, max = Math.ceil(puncak / langkah) * langkah, top = d.reduce((a, b) => b.n > a.n ? b : a, d[0]);

    // garis bantu + angka skala: dipakai ulang supaya posisinya bergeser halus saat filter diganti
    const jumlahGaris = max / langkah;
    while (skala.children.length > jumlahGaris) skala.lastChild.remove();
    while (skala.children.length < jumlahGaris) {
        const g = document.createElement('div');
        g.style.bottom = '0%';
        g.innerHTML = '<span></span>';
        skala.appendChild(g);
    }
    // batang: dibuat sekali, setelah itu hanya diubah tingginya (CSS yang menganimasikan)
    const baru = batang.children.length !== d.length;
    if (baru) {
        batang.replaceChildren(...d.map(() => {
            const kolom = document.createElement('div');
            kolom.innerHTML = '<i style="height:0%"></i><span></span>';
            return kolom;
        }));
    }
    requestAnimationFrame(() => requestAnimationFrame(() => {
        Array.from(skala.children).forEach((g, i) => {
            const v = (i + 1) * langkah;
            g.style.bottom = (v / max * 100) + '%';
            g.firstChild.textContent = v;
        });
        d.forEach((x, i) => {
            const kolom = batang.children[i];
            kolom.firstChild.style.height = (x.n / max * 100) + '%';
            kolom.firstChild.title = x.n + ' kunjungan';
            kolom.lastChild.textContent = x.nama.toUpperCase();
            kolom.className = (x === top && x.n) ? 'top' : '';
        });
    }));
    ringkas.textContent = top && top.n
        ? `Kunjungan artikel tertinggi dalam kurun waktu ${p} terakhir berada pada kategori ${top.nama} dengan jumlah kunjungan ${top.n} pembaca.`
        : `Belum ada kunjungan dalam kurun waktu ${p} terakhir.`;
    document.querySelectorAll('.filter button').forEach(b => b.classList.toggle('on', b.dataset.p === p));
}
document.querySelectorAll('.filter button').forEach(b => b.onclick = () => tampil(b.dataset.p));
tampil('minggu');
</script>
@endpush
