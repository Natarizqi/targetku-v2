@php
    $judul = $dataKpi->namaKpi ? $dataKpi->namaKpi->nama : $dataKpi->nama;
    $area = $dataKpi->areaKinerjaUtama?->nama;
    $instansi = $dataKpi->instansi?->nama_instansi;
@endphp

<div class="flex flex-col gap-1 max-w-[360px]">
    <a href="{{ route('data-kpi.detail.index', $dataKpi->id) }}"
       class="font-medium text-foreground hover:text-primary transition-colors leading-snug line-clamp-2">
        {{ $judul }}
    </a>

    <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[11px] text-muted-foreground">
        @if($area)
            <span class="kt-badge kt-badge-xs kt-badge-light kt-badge-secondary">{{ $area }}</span>
        @endif
        @if($instansi)
            <span class="truncate max-w-[180px]" title="{{ $instansi }}">{{ $instansi }}</span>
        @endif
        @if($dataKpi->tahun)
            <span class="tabular-nums">· {{ $dataKpi->tahun }}</span>
        @endif
    </div>
</div>
