@php
    $pct = min(100, max(0, (float) ($dataProgress ?? 0)));
@endphp
<div class="flex flex-col gap-1 min-w-[160px] tabular-nums">
    <div class="flex items-center justify-between gap-2 text-xs">
        <span class="font-medium text-foreground">{{ $kpi->programKerjaSelesai ?? 0 }}/{{ $kpi->totalProgramKerja ?? 0 }} proker</span>
        <span class="text-muted-foreground">{{ $dataProgress ?? 0 }}%</span>
    </div>
    <div class="h-1.5 w-full rounded-full bg-muted overflow-hidden">
        <div class="h-full rounded-full bg-primary" style="width: {{ $pct }}%"></div>
    </div>
    <div class="flex flex-wrap gap-2 text-[11px] text-muted-foreground">
        <span>Berjalan: {{ $kpi->programKerjaBerjalan ?? 0 }}</span>
        @if(($kpi->programKerjaTerlambat ?? 0) > 0)
            <span class="text-destructive">Terlambat: {{ $kpi->programKerjaTerlambat }}</span>
        @endif
    </div>
</div>
