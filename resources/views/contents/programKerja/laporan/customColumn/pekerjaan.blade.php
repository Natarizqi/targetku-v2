@php
    $pct = min(100, max(0, (float) ($dataProgress ?? 0)));
@endphp
<div class="flex flex-col gap-1 min-w-[150px] tabular-nums">
    <div class="flex items-center justify-between gap-2 text-xs">
        <span class="font-medium text-foreground">{{ $itemAktifitas->selesai ?? 0 }}/{{ $itemAktifitas->semuaPekerjaan ?? 0 }} selesai</span>
        <span class="text-muted-foreground">{{ $dataProgress ?? 0 }}%</span>
    </div>
    <div class="h-1.5 w-full rounded-full bg-muted overflow-hidden">
        <div class="h-full rounded-full bg-primary" style="width: {{ $pct }}%"></div>
    </div>
    @if(($itemAktifitas->terlambat ?? 0) > 0)
        <span class="text-[11px] text-destructive">{{ $itemAktifitas->terlambat }} terlambat</span>
    @endif
</div>
