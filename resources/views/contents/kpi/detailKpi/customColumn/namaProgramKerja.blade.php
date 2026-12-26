@php
    $isNonaktif = ($programKerja->status_program_kerja ?? 'aktif') !== 'aktif';
@endphp
<div class="flex flex-col gap-1 min-w-[220px]">
    <a href="{{ route('program-kerja.lihat.index', $programKerja->id) }}"
       class="font-semibold text-foreground hover:text-primary inline-flex items-center gap-1.5 transition-colors leading-snug">
        <span>{{ $programKerja->nama_program_kerja }}</span>
        <i class="ki-filled ki-arrow-up-right text-xs text-muted-foreground shrink-0"></i>
    </a>
    <div class="flex flex-wrap items-center gap-1.5 text-xs text-muted-foreground">
        {!! $programKerja->status_pengerjaan_human !!}
        @if($isNonaktif)
            <span class="kt-badge kt-badge-sm kt-badge-outline text-muted-foreground">Nonaktif</span>
        @endif
        @if($programKerja->status_terlambat)
            {!! $programKerja->status_terlambat !!}
        @endif
        @if($programKerja->leader?->nama_lengkap)
            <span class="text-muted-foreground">&middot; {{ $programKerja->leader->nama_lengkap }}</span>
        @endif
    </div>
</div>
