@php
    $anggaran = (float) ($pekerjaan->anggaran ?? 0);
    $biaya = (float) ($pekerjaan->biaya ?? 0);
    $pct = $anggaran > 0 ? min(100, round(($biaya / $anggaran) * 100)) : 0;
    $over = $anggaran > 0 && $biaya > $anggaran;
@endphp

<button type="button"
        onclick="openBiayaPekerjaanModal({{ $pekerjaan->id }}, {{ $biaya }})"
        class="flex flex-col gap-1 text-left w-full max-w-[165px] group"
        title="Klik untuk input/ubah realisasi biaya · Pagu: {{ $pekerjaan->anggaran_format_human }}">
    <span class="text-xs font-medium text-foreground group-hover:text-primary transition-colors tabular-nums whitespace-nowrap">
        Rp {{ number_format($biaya, 0, ',', '.') }}
    </span>
    <div class="flex items-center gap-1.5">
        <div class="flex-1 h-1.5 rounded-full bg-muted overflow-hidden min-w-[64px]">
            <div class="h-full rounded-full {{ $over ? 'bg-destructive' : 'bg-primary' }}" style="width: {{ $pct }}%"></div>
        </div>
        <span class="text-[11px] text-muted-foreground tabular-nums shrink-0">{{ $pct }}%</span>
    </div>
</button>
