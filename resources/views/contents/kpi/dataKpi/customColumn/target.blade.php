@php
    $unit = $dataKpi->pengukuran_kpi ?? '';
    $pembanding = $dataKpi->pembanding_kpi ?? '';
    $hasRealisasi = $dataKpi->realisasi !== null && $dataKpi->realisasi !== '';
@endphp

<div class="flex flex-col gap-0.5 tabular-nums whitespace-nowrap">
    <span class="text-sm font-semibold text-foreground">
        {{ trim($pembanding . ' ' . $dataKpi->target . ' ' . $unit) }}
    </span>
    @if($hasRealisasi)
        <span class="text-xs text-muted-foreground">
            Realisasi: <strong class="text-foreground font-medium">{{ $dataKpi->realisasi }}{{ $unit ? ' ' . $unit : '' }}</strong>
        </span>
    @else
        <span class="text-xs text-muted-foreground italic">Realisasi belum diisi</span>
    @endif
</div>
