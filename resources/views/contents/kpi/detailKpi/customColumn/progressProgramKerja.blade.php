@php
    $total = (int) ($programKerja->total_pekerjaan ?? 0);
    $selesai = (int) ($programKerja->pekerjaan_selesai ?? 0);
    $pct = $total > 0 ? min(100, round(($selesai / $total) * 100)) : 0;
    $barClass = ($pct >= 100 && $total > 0) ? 'bg-emerald-500' : 'bg-primary';
@endphp
<div class="flex flex-col gap-1 min-w-[140px] tabular-nums">
    <div class="flex items-center justify-between gap-2 text-xs">
        <span class="font-semibold {{ ($pct >= 100 && $total > 0) ? 'text-emerald-600 dark:text-emerald-400' : 'text-foreground' }}">{{ $pct }}%</span>
        <span class="text-muted-foreground">{{ $selesai }}/{{ $total }} selesai</span>
    </div>
    <div class="h-1.5 w-full rounded-full bg-muted overflow-hidden">
        <div class="h-full rounded-full {{ $barClass }}" style="width: {{ $pct }}%"></div>
    </div>
</div>
