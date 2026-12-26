@php
    $total = (int) ($kpi->totalProgramKerja ?? 0);
    $selesai = (int) ($kpi->programKerjaSelesai ?? 0);
    $berjalan = (int) ($kpi->programKerjaBerjalan ?? 0);
    $pending = (int) ($kpi->programKerjaPending ?? 0);
    $terlambat = (int) ($kpi->programKerjaTerlambat ?? 0);
    $pct = min(100, max(0, (float) ($dataProgress ?? 0)));
    $pctDisplay = round($pct);
    $barClass = $pct >= 100 && $total > 0 ? 'bg-emerald-500' : 'bg-primary';
@endphp
<div class="flex flex-col gap-1 min-w-[165px] tabular-nums">
    <div class="flex items-center justify-between gap-2 text-xs">
        <span class="font-semibold text-foreground">{{ $selesai }}/{{ $total }} proker</span>
        <span class="{{ $pct >= 100 && $total > 0 ? 'text-emerald-600 dark:text-emerald-400 font-semibold' : 'text-muted-foreground' }}">{{ $pctDisplay }}%</span>
    </div>
    <div class="h-1.5 w-full rounded-full bg-muted overflow-hidden">
        <div class="h-full rounded-full {{ $barClass }}" style="width: {{ $pct }}%"></div>
    </div>
    <div class="flex flex-wrap gap-2 text-[11px] text-muted-foreground">
        @if($total === 0)
            <span>Belum ada proker</span>
        @else
            @if($berjalan > 0)
                <span>Berjalan: {{ $berjalan }}</span>
            @endif
            @if($pending > 0)
                <span>Pending: {{ $pending }}</span>
            @endif
            @if($terlambat > 0)
                <span class="text-destructive font-medium">Terlambat: {{ $terlambat }}</span>
            @endif
            @if($berjalan === 0 && $pending === 0 && $terlambat === 0)
                <span class="text-emerald-600 dark:text-emerald-400">Semua selesai</span>
            @endif
        @endif
    </div>
</div>
