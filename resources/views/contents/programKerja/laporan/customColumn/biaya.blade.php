@php
    $pct = min(100, max(0, (float) ($hitungAnggaran['biayaDigunakan'] ?? 0)));
    $isOver = ((float) ($hitungAnggaran['biayaDigunakan'] ?? 0)) > 100;
@endphp
<div class="flex flex-col gap-1 min-w-[160px] tabular-nums">
    <div class="flex items-center justify-between gap-2 text-xs">
        <span class="font-medium text-foreground">{{ $hitungAnggaran['biayaPekerjaan'] ?? 'Rp 0,00' }}</span>
        <span class="{{ $isOver ? 'text-destructive font-semibold' : 'text-muted-foreground' }}">{{ $hitungAnggaran['biayaDigunakan'] ?? 0 }}%</span>
    </div>
    <div class="h-1.5 w-full rounded-full bg-muted overflow-hidden">
        <div class="h-full rounded-full {{ $isOver ? 'bg-destructive' : 'bg-primary' }}" style="width: {{ $pct }}%"></div>
    </div>
    <span class="text-[11px] text-muted-foreground">Pagu: {{ $itemAktifitas->totalBiaya?->totalBiayaFormatHuman ?? 'Rp 0,00' }}</span>
</div>
