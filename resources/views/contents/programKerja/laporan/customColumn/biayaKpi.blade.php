@php
    $pctRaw = (float) ($biayaDigunakan ?? 0);
    $pct = min(100, max(0, $pctRaw));
    $pctDisplay = round($pctRaw);
    $isOver = $pctRaw > 100;
    $realisasiFmt = str_replace(',00', '', (string) ($biayaPekerjaan ?? 'Rp 0'));
    $paguFmt = str_replace(',00', '', (string) ($totalBiaya ?? 'Rp 0'));
    $barClass = $isOver ? 'bg-destructive' : ($pct >= 100 ? 'bg-emerald-500' : 'bg-primary');
@endphp
<div class="flex flex-col gap-1 min-w-[170px] tabular-nums">
    <div class="flex items-center justify-between gap-2 text-xs">
        <span class="font-semibold text-foreground">{{ $realisasiFmt }}</span>
        <span class="{{ $isOver ? 'text-destructive font-semibold' : 'text-muted-foreground' }}">{{ $pctDisplay }}%</span>
    </div>
    <div class="h-1.5 w-full rounded-full bg-muted overflow-hidden">
        <div class="h-full rounded-full {{ $barClass }}" style="width: {{ $pct }}%"></div>
    </div>
    <span class="text-[11px] text-muted-foreground">Pagu: {{ $paguFmt }}</span>
</div>
