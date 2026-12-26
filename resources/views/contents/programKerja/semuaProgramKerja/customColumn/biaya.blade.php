@php
    $pagu = (float) ($programKerja->totalBiaya?->total_biaya ?? 0);
    $realisasi = (float) ($programKerja->totalRealisasi ?? 0);
    $pct = $pagu > 0 ? min(100, round(($realisasi / $pagu) * 100)) : 0;
    $over = $pagu > 0 && $realisasi > $pagu;
@endphp

<div class="flex flex-col gap-1 min-w-[155px] max-w-[185px] tabular-nums">
    <div class="flex items-center justify-between gap-2 text-xs">
        <span class="font-medium text-foreground whitespace-nowrap">Rp {{ number_format($realisasi, 0, ',', '.') }}</span>
        <span class="text-[11px] font-medium {{ $over ? 'text-destructive' : 'text-secondary-foreground' }}">{{ $pct }}%</span>
    </div>
    <div class="h-1.5 rounded-full bg-muted overflow-hidden">
        <div class="h-full rounded-full {{ $over ? 'bg-destructive' : 'bg-primary' }}" style="width: {{ $pct }}%"></div>
    </div>
    <span class="text-[11px] text-muted-foreground whitespace-nowrap">Pagu: Rp {{ number_format($pagu, 0, ',', '.') }}</span>
</div>
