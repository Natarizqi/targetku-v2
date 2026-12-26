@php
    $anggaran = (float) ($pekerjaan->anggaran ?? 0);
    $biaya = (float) ($pekerjaan->biaya ?? 0);
    $pct = $anggaran > 0 ? min(100, round(($biaya / $anggaran) * 100)) : 0;
    $over = $anggaran > 0 && $biaya > $anggaran;
@endphp

<button type="button"
        onclick="openBiayaPekerjaanModal({{ $pekerjaan->id }}, {{ $biaya }}, {{ $anggaran }}, {{ json_encode($pekerjaan->judul ?? '') }})"
        class="group flex flex-col gap-1 text-left w-full max-w-[195px] rounded-lg border border-border bg-muted/30 hover:border-primary/50 hover:bg-primary/5 px-2.5 py-1.5 transition-colors cursor-pointer"
        title="Klik untuk input/ubah realisasi biaya">
    <div class="flex items-center justify-between gap-2">
        <span class="text-xs font-semibold text-foreground group-hover:text-primary transition-colors tabular-nums whitespace-nowrap">
            Rp {{ number_format($biaya, 0, ',', '.') }}
        </span>
        <i class="ki-filled ki-notepad-edit text-[11px] text-muted-foreground group-hover:text-primary transition-colors shrink-0"></i>
    </div>
    <div class="flex items-center gap-1.5">
        <div class="flex-1 h-1.5 rounded-full bg-muted overflow-hidden min-w-[60px]">
            <div class="h-full rounded-full {{ $over ? 'bg-destructive' : 'bg-primary' }}" style="width: {{ $pct }}%"></div>
        </div>
        <span class="text-[11px] font-medium {{ $over ? 'text-destructive' : 'text-secondary-foreground' }} tabular-nums shrink-0">{{ $pct }}%</span>
    </div>
    <div class="text-[11px] text-muted-foreground tabular-nums whitespace-nowrap">
        Anggaran: Rp {{ number_format($anggaran, 0, ',', '.') }}
    </div>
</button>
