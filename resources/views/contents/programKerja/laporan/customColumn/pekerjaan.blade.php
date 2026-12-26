@php
    $pct = min(100, max(0, (float) ($dataProgress ?? 0)));
    $selesai = (int) ($itemAktifitas->selesai ?? 0);
    $total = (int) ($itemAktifitas->semuaPekerjaan ?? 0);
@endphp
<div class="flex flex-col gap-1 min-w-[135px] max-w-[165px] tabular-nums">
    <div class="flex items-center justify-between gap-2 text-xs">
        <span class="font-semibold text-foreground">{{ round($pct) }}%</span>
        <span class="text-muted-foreground">{{ $selesai }}/{{ $total }} selesai</span>
    </div>
    <div class="h-1.5 w-full rounded-full bg-muted overflow-hidden">
        <div class="h-full rounded-full {{ $pct >= 100 && $total > 0 ? 'bg-emerald-500' : 'bg-primary' }}" style="width: {{ $pct }}%"></div>
    </div>
    @if(($itemAktifitas->terlambat ?? 0) > 0)
        <span class="text-[11px] text-destructive font-medium">{{ $itemAktifitas->terlambat }} terlambat</span>
    @endif
</div>
