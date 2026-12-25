<x-card title="Ringkasan Program Kerja & Anggaran" subtitle="Agregasi progres dan serapan biaya program kerja pendukung KPI" class="h-full">
    @if(!empty($kpi))
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-4">
            <div class="rounded-lg border border-border p-3">
                <div class="text-xs text-muted-foreground">Total Proker</div>
                <div class="mt-1 text-lg font-medium text-mono tabular-nums">{{ $kpi->totalProgramKerja ?? 0 }}</div>
            </div>
            <div class="rounded-lg border border-border p-3">
                <div class="text-xs text-muted-foreground">Selesai</div>
                <div class="mt-1 text-lg font-medium text-mono tabular-nums">{{ $kpi->programKerjaSelesai ?? 0 }}</div>
            </div>
            <div class="rounded-lg border border-border p-3">
                <div class="text-xs text-muted-foreground">Berjalan</div>
                <div class="mt-1 text-lg font-medium text-mono tabular-nums">{{ $kpi->programKerjaBerjalan ?? 0 }}</div>
            </div>
            <div class="rounded-lg border border-border p-3">
                <div class="text-xs text-muted-foreground">Terlambat</div>
                <div class="mt-1 text-lg font-medium text-destructive tabular-nums">{{ $kpi->programKerjaTerlambat ?? 0 }}</div>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4 pt-3 border-t border-border text-xs">
            <div class="flex flex-col gap-1.5">
                <div class="flex justify-between">
                    <span class="text-secondary-foreground">Progres Proker</span>
                    <span class="font-medium text-mono tabular-nums">{{ $progressKpi ?? 0 }}%</span>
                </div>
                <div class="h-2 rounded-full bg-muted overflow-hidden">
                    <div class="h-full bg-primary rounded-full" style="width: {{ min(100, (float) ($progressKpi ?? 0)) }}%"></div>
                </div>
            </div>
            <div class="flex flex-col gap-1.5">
                <div class="flex justify-between">
                    <span class="text-secondary-foreground">Serapan Biaya ({{ $biayaKpi['biayaDigunakan'] ?? 0 }}%)</span>
                    <span class="font-medium text-mono tabular-nums">{{ $biayaKpi['biayaPekerjaan'] ?? 'Rp 0,00' }} / {{ $biayaKpi['totalBiaya'] ?? 'Rp 0,00' }}</span>
                </div>
                <div class="h-2 rounded-full bg-muted overflow-hidden">
                    <div class="h-full bg-primary rounded-full" style="width: {{ min(100, (float) ($biayaKpi['biayaDigunakan'] ?? 0)) }}%"></div>
                </div>
            </div>
        </div>
    @else
        <x-empty-state title="Belum ada program kerja terkait" />
    @endif
</x-card>
