@php
    $pct = min(100, max(0, (float) ($dataProgress ?? 0)));
    $selesai = (int) ($programKerja->selesai ?? 0);
    $total = (int) ($programKerja->totalPekerjaan ?? 0);
    $terlambat = (int) ($programKerja->terlambat ?? 0);
@endphp

<div class="flex flex-col gap-1 min-w-[115px] max-w-[140px] tabular-nums">
    <div class="flex items-center justify-between text-xs">
        <span class="font-semibold text-foreground">{{ $pct }}%</span>
        <span class="text-muted-foreground">{{ $selesai }}/{{ $total }} selesai</span>
    </div>
    <div class="h-1.5 rounded-full bg-muted overflow-hidden">
        <div class="h-full rounded-full {{ $pct >= 100 && $total > 0 ? 'bg-emerald-500' : 'bg-primary' }}" style="width: {{ $pct }}%"></div>
    </div>
    @if($terlambat > 0)
        <span class="text-[11px] text-destructive font-medium">{{ $terlambat }} terlambat</span>
    @endif
</div>
