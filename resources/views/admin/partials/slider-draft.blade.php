<div class="slider-draft">
    <a href="{{ route('admin.draft') }}" class="{{ $aktif === 'artikel' ? 'on' : '' }}">ARTIKEL</a>
    <a href="{{ route('admin.draft', ['jenis' => 'tour']) }}" class="{{ $aktif === 'tour' ? 'on' : '' }}">VIRTUAL TOUR</a>
</div>
