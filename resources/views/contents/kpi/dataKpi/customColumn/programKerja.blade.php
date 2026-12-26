@php
    $count = (int) ($dataKpi->totalProgramKerja ?? 0);
@endphp

<a href="{{ route('data-kpi.detail.index', $dataKpi->id) }}"
   class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium whitespace-nowrap transition-colors {{ $count > 0 ? 'border border-border bg-muted/40 text-foreground hover:border-primary/50 hover:text-primary' : 'border border-dashed border-border text-muted-foreground hover:border-primary/50 hover:text-primary' }}"
   title="Lihat program kerja yang terkait dengan KPI ini">
    <i class="ki-filled ki-briefcase text-xs"></i>
    <span class="tabular-nums">{{ $count > 0 ? $count . ' Proker' : 'Belum ada' }}</span>
</a>
