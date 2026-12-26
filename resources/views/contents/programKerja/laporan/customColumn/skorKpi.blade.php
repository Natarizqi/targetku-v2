@php
    $bobot = (float) ($kpi->bobot ?? 0);
    $skor = (float) ($kpi->skor_akhir ?? 0);
    $realisasi = $kpi->realisasi;
    $pengukuran = $kpi->unit_pengukuran_id ? ($kpi->pengukuran_kpi ?? '') : '';
    $rasio = $bobot > 0 ? min(100, max(0, round(($skor / $bobot) * 100))) : 0;
    $barClass = $rasio >= 90 ? 'bg-emerald-500' : ($rasio > 0 ? 'bg-primary' : 'bg-muted-foreground/30');
@endphp
<div class="flex flex-col gap-1 min-w-[140px] tabular-nums">
    <div class="flex items-center justify-between gap-2 text-xs">
        <span class="font-semibold text-foreground">{{ number_format($skor, 1, ',', '.') }}</span>
        <span class="text-muted-foreground">/ {{ number_format($bobot, 0, ',', '.') }}</span>
    </div>
    <div class="h-1.5 w-full rounded-full bg-muted overflow-hidden">
        <div class="h-full rounded-full {{ $barClass }}" style="width: {{ $rasio }}%"></div>
    </div>
    <span class="text-[11px] text-muted-foreground">
        @if($realisasi !== null && $realisasi !== '')
            Realisasi: {{ $realisasi }}{{ $pengukuran ? ' ' . $pengukuran : '' }}
        @else
            Belum ada realisasi
        @endif
    </span>
</div>
