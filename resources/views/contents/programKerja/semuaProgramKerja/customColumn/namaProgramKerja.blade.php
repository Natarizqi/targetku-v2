@php
    $instansiNama = $programKerja->instansi?->nama_instansi;
    $kpiCount = (int) ($programKerja->totalKpi ?? 0);
    $isNonaktif = ($programKerja->status_program_kerja ?? 'aktif') !== 'aktif';
@endphp

<div class="flex flex-col gap-1 max-w-[330px]">
    <a href="{{ route('program-kerja.lihat.index', $programKerja->id) }}"
       class="font-medium text-foreground hover:text-primary transition-colors leading-snug line-clamp-2">
        {{ $programKerja->nama_program_kerja }}
    </a>

    <div class="flex flex-wrap items-center gap-1.5 text-[11px] text-muted-foreground">
        @if($instansiNama)
            <span class="truncate max-w-[180px]" title="{{ $instansiNama }}">{{ $instansiNama }}</span>
        @endif

        @if($kpiCount > 0)
            <span class="kt-badge kt-badge-xs kt-badge-light kt-badge-primary tabular-nums">{{ $kpiCount }} KPI</span>
        @endif

        @if($isNonaktif)
            <span class="kt-badge kt-badge-xs kt-badge-light kt-badge-secondary">Nonaktif</span>
        @endif

        @if($programKerja->status_terlambat)
            {!! $programKerja->status_terlambat !!}
        @endif
    </div>
</div>
