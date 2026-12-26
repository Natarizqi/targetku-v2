@php
    $total = (int) ($kpi->totalProgramKerja ?? 0);
    $selesai = (int) ($kpi->programKerjaSelesai ?? 0);
    $berjalan = (int) ($kpi->programKerjaBerjalan ?? 0);
    $terlambat = (int) ($kpi->programKerjaTerlambat ?? 0);

    $progresRaw = (float) ($progressKpi ?? 0);
    $progresPct = min(100, max(0, $progresRaw));
    $progresBarClass = ($progresPct >= 100 && $total > 0) ? 'bg-emerald-500' : 'bg-primary';

    $serapanRaw = (float) ($biayaKpi['biayaDigunakan'] ?? 0);
    $serapanPct = min(100, max(0, $serapanRaw));
    $isOverBudget = $serapanRaw > 100;
    $serapanBarClass = $isOverBudget ? 'bg-destructive' : ($serapanPct >= 100 ? 'bg-emerald-500' : 'bg-primary');

    $biayaRealisasiFmt = str_replace(',00', '', (string) ($biayaKpi['biayaPekerjaan'] ?? 'Rp 0'));
    $biayaPaguFmt = str_replace(',00', '', (string) ($biayaKpi['totalBiaya'] ?? 'Rp 0'));
@endphp

<x-card title="Ringkasan Program Kerja & Anggaran" subtitle="Agregasi progres dan serapan biaya program kerja pendukung KPI" class="h-full">
    @if(!empty($kpi))
        <div class="flex flex-col justify-between h-full gap-4">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div class="rounded-lg border border-border bg-muted/20 p-3.5">
                    <div class="text-xs text-muted-foreground">Total Proker</div>
                    <div class="mt-1.5 text-xl font-semibold text-foreground tabular-nums">{{ $total }}</div>
                </div>
                <div class="rounded-lg border border-border bg-muted/20 p-3.5">
                    <div class="text-xs text-muted-foreground">Selesai</div>
                    <div class="mt-1.5 text-xl font-semibold tabular-nums {{ $selesai > 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-foreground' }}">{{ $selesai }}</div>
                </div>
                <div class="rounded-lg border border-border bg-muted/20 p-3.5">
                    <div class="text-xs text-muted-foreground">Berjalan</div>
                    <div class="mt-1.5 text-xl font-semibold tabular-nums {{ $berjalan > 0 ? 'text-primary' : 'text-foreground' }}">{{ $berjalan }}</div>
                </div>
                <div class="rounded-lg border border-border bg-muted/20 p-3.5">
                    <div class="text-xs text-muted-foreground">Terlambat</div>
                    <div class="mt-1.5 text-xl font-semibold tabular-nums {{ $terlambat > 0 ? 'text-destructive' : 'text-muted-foreground' }}">{{ $terlambat }}</div>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4 pt-3 border-t border-border text-xs tabular-nums">
                <div class="flex flex-col gap-1.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-secondary-foreground">Progres Proker</span>
                        <span class="font-semibold {{ ($progresPct >= 100 && $total > 0) ? 'text-emerald-600 dark:text-emerald-400' : 'text-foreground' }}">
                            {{ round($progresRaw) }}%
                        </span>
                    </div>
                    <div class="h-2 rounded-full bg-muted overflow-hidden">
                        <div class="h-full rounded-full transition-all {{ $progresBarClass }}" style="width: {{ $progresPct }}%"></div>
                    </div>
                    <span class="text-[11px] text-muted-foreground">
                        {{ $selesai }} dari {{ $total }} program kerja selesai
                    </span>
                </div>
                <div class="flex flex-col gap-1.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-secondary-foreground">Serapan Anggaran</span>
                        <span class="font-semibold {{ $isOverBudget ? 'text-destructive' : 'text-foreground' }}">
                            {{ round($serapanRaw) }}%
                        </span>
                    </div>
                    <div class="h-2 rounded-full bg-muted overflow-hidden">
                        <div class="h-full rounded-full transition-all {{ $serapanBarClass }}" style="width: {{ $serapanPct }}%"></div>
                    </div>
                    <span class="text-[11px] text-muted-foreground">
                        <strong class="font-medium text-foreground">{{ $biayaRealisasiFmt }}</strong> / {{ $biayaPaguFmt }}
                    </span>
                </div>
            </div>
        </div>
    @else
        <x-empty-state title="Belum ada program kerja terkait" />
    @endif
</x-card>
