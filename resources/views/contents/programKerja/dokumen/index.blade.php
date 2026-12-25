@extends('layouts.app')

@section('title', 'Dokumen Program Kerja')

@section('content')
    @livewire('program-kerja.header-program-kerja', ['programKerjaId' => $programKerja->id])

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div class="kt-input max-w-sm">
            <i class="ki-filled ki-magnifier text-muted-foreground"></i>
            <input type="text" id="search_dokumen_proker" placeholder="Cari nama file dokumen..." />
        </div>
    </div>

    @livewire('program-kerja.semua-file-pendukung', ['programKerjaId' => $programKerja->id])
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    let t = null;
    document.getElementById('search_dokumen_proker')?.addEventListener('input', (e) => {
        clearTimeout(t);
        t = setTimeout(() => {
            if (window.Livewire) window.Livewire.dispatch('cariData', { term: e.target.value });
        }, 300);
    });
});
</script>
@endpush
