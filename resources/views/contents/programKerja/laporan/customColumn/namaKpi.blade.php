<div class="flex flex-col gap-0.5 min-w-[180px]">
    <a href="{{ route('data-kpi.detail.index', $kpi->id) }}"
       class="font-medium text-foreground hover:text-primary transition-colors">
        {{ $kpi->namaKpi?->nama ?? $kpi->nama }}
    </a>
    <span class="text-xs text-muted-foreground tabular-nums">
        Tahun {{ $kpi->tahun }} &middot; Target: {{ $kpi->target ?? '-' }} {{ $kpi->unit_pengukuran_human ?? '' }} &middot; Bobot: {{ $kpi->bobot ?? 0 }}%
    </span>
</div>
