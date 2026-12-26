@php
    $namaArea = $kpi->areaKinerjaUtama?->nama ?? $kpi->area_kinerja;
    $namaIndikator = $kpi->namaKpi?->nama ?? $kpi->nama;
    $pembanding = $kpi->pembanding_id ? ($kpi->pembanding_kpi ?? '') : '';
    $pengukuran = $kpi->unit_pengukuran_id ? ($kpi->pengukuran_kpi ?? '') : '';
    $targetLabel = trim(($pembanding ? $pembanding . ' ' : '') . ($kpi->target ?? '-') . ($pengukuran ? ' ' . $pengukuran : ''));
@endphp
<div class="flex flex-col gap-1 min-w-[240px]">
    <div class="flex flex-wrap items-center gap-1.5">
        @if($namaArea && $namaArea !== '-')
            <span class="kt-badge kt-badge-outline kt-badge-sm">{{ $namaArea }}</span>
        @endif
        <span class="text-[11px] font-medium text-muted-foreground tabular-nums">{{ $kpi->tahun }}</span>
    </div>
    <a href="{{ route('data-kpi.detail.index', $kpi->id) }}"
       class="font-semibold text-foreground hover:text-primary transition-colors leading-snug">
        {{ $namaIndikator }}
    </a>
    <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs text-muted-foreground tabular-nums">
        @if($kpi->instansi?->nama_instansi)
            <span class="truncate max-w-[200px]" title="{{ $kpi->instansi->nama_instansi }}">
                {{ $kpi->instansi->nama_instansi }}
            </span>
            <span>&middot;</span>
        @endif
        <span>Target: <strong class="font-medium text-foreground">{{ $targetLabel }}</strong></span>
        <span>&middot;</span>
        <span>Bobot: <strong class="font-medium text-foreground">{{ number_format((float) ($kpi->bobot ?? 0), 0, ',', '.') }}%</strong></span>
    </div>
</div>
