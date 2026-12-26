@php
    $bobot = (float) ($dataKpi->bobot ?? 0);
    $skorAkhir = $dataKpi->skor_akhir !== null ? (float) $dataKpi->skor_akhir : null;
    $skor = $dataKpi->skor !== null ? (float) $dataKpi->skor : null;
    $pct = ($bobot > 0 && $skorAkhir !== null) ? min(100, max(0, round(($skorAkhir / $bobot) * 100))) : 0;
    $barCls = $pct >= 90 ? 'bg-emerald-500' : ($pct >= 60 ? 'bg-primary' : 'bg-amber-500');
@endphp

<div class="flex flex-col gap-1 min-w-[125px] max-w-[155px] tabular-nums">
    @if($skorAkhir !== null)
        <div class="flex items-center justify-between gap-2 text-xs">
            <span class="font-semibold text-foreground">{{ rtrim(rtrim(number_format($skorAkhir, 1, ',', '.'), '0'), ',') }}</span>
            <span class="text-[11px] text-muted-foreground">/ {{ rtrim(rtrim(number_format($bobot, 1, ',', '.'), '0'), ',') }} ({{ $pct }}%)</span>
        </div>
        <div class="h-1.5 rounded-full bg-muted overflow-hidden">
            <div class="h-full rounded-full {{ $barCls }}" style="width: {{ $pct }}%"></div>
        </div>
        @if($skor !== null)
            <span class="text-[11px] text-muted-foreground">Skor: {{ rtrim(rtrim(number_format($skor, 1, ',', '.'), '0'), ',') }}</span>
        @endif
    @else
        <span class="text-xs text-muted-foreground italic">Belum dinilai</span>
    @endif
</div>
