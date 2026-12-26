@php
    $realisasi = (float) ($programKerja->total_biaya_pekerjaan ?? 0);
    $pagu = (float) ($programKerja->totalBiaya?->total_biaya ?? 0);
    $pctRaw = $pagu > 0 ? ($realisasi / $pagu) * 100 : 0;
    $pct = min(100, max(0, $pctRaw));
    $isOver = $pctRaw > 100;
    $barClass = $isOver ? 'bg-destructive' : ($pct >= 100 && $pagu > 0 ? 'bg-emerald-500' : 'bg-primary');
    $realisasiFmt = 'Rp ' . number_format($realisasi, 0, ',', '.');
    $paguFmt = 'Rp ' . number_format($pagu, 0, ',', '.');
@endphp
<div class="flex flex-col gap-1 min-w-[165px] tabular-nums">
    <div class="flex items-center justify-between gap-2 text-xs">
        <span class="font-semibold text-foreground">{{ $realisasiFmt }}</span>
        <span class="{{ $isOver ? 'text-destructive font-semibold' : 'text-muted-foreground' }}">{{ round($pctRaw) }}%</span>
    </div>
    <div class="h-1.5 w-full rounded-full bg-muted overflow-hidden">
        <div class="h-full rounded-full {{ $barClass }}" style="width: {{ $pct }}%"></div>
    </div>
    <span class="text-[11px] text-muted-foreground">Pagu: {{ $paguFmt }}</span>
</div>
