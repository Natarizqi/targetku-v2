<div class="flex flex-col">
    <span class="font-medium text-foreground">{{ $pekerjaan->judul }}</span>
    @if($pekerjaan->kpiPekerjaan)
        <span class="text-xs text-muted-foreground">KPI: {{ $pekerjaan->kpiPekerjaan->nama }}</span>
    @endif
</div>
