<x-card title="Hasil & Skor KPI" subtitle="Realisasi pencapaian dan perhitungan skor akhir" class="h-full">
    @if(!empty($kpi))
        <div class="grid grid-cols-3 gap-3">
            <div class="rounded-lg border border-border p-3.5">
                <div class="text-xs text-muted-foreground">Realisasi</div>
                <div class="mt-1 text-xl font-medium text-mono tabular-nums">{{ $kpi->realisasi ?? '—' }}</div>
            </div>
            <div class="rounded-lg border border-border p-3.5">
                <div class="text-xs text-muted-foreground">Skor</div>
                <div class="mt-1 text-xl font-medium text-mono tabular-nums">{{ $kpi->skor ?? '—' }}</div>
            </div>
            <div class="rounded-lg border border-border p-3.5">
                <div class="text-xs text-muted-foreground">Skor Akhir</div>
                <div class="mt-1 text-xl font-medium text-primary tabular-nums">{{ $kpi->skor_akhir ?? '—' }}</div>
            </div>
        </div>
    @else
        <x-empty-state title="Data KPI tidak tersedia" />
    @endif
</x-card>
