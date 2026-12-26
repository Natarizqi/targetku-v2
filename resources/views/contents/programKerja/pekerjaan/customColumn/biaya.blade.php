@php
    $anggaran = (float) ($pekerjaan->anggaran ?? 0);
    $biaya = (float) ($pekerjaan->biaya ?? 0);
    $pct = $anggaran > 0 ? min(100, round(($biaya / $anggaran) * 100)) : 0;
    $over = $anggaran > 0 && $biaya > $anggaran;
@endphp

<button type="button"
        onclick="openBiayaPekerjaanModal({{ $pekerjaan->id }}, {{ $biaya }})"
        class="group flex flex-col gap-1 text-left w-full max-w-[175px] rounded-lg border border-border bg-muted/30 hover:border-primary/50 hover:bg-primary/5 px-2.5 py-1.5 transition-colors cursor-pointer"
        title="Klik untuk input/ubah realisasi biaya · Pagu: {{ $pekerjaan->anggaran_format_human }}">
    <div class="flex items-center justify-between gap-2">
        <span class="text-xs font-medium text-foreground group-hover:text-primary transition-colors tabular-nums whitespace-nowrap">
            Rp {{ number_format($biaya, 0, ',', '.') }}
        </span>
        <i class="ki-filled ki-notepad-edit text-[11px] text-muted-foreground group-hover:text-primary transition-colors shrink-0"></i>
    </div>
    <div class="flex items-center gap-1.5">
        <div class="flex-1 h-1.5 rounded-full bg-muted overflow-hidden min-w-[60px]">
            <div class="h-full rounded-full {{ $over ? 'bg-destructive' : 'bg-primary' }}" style="width: {{ $pct }}%"></div>
        </div>
        <span class="text-[11px] text-muted-foreground tabular-nums shrink-0">{{ $pct }}%</span>
    </div>
</button>
