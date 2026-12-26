@php
    $bobot = (float) ($kpi->bobot ?? 0);
    $skorAkhir = $kpi?->skor_akhir !== null ? (float) $kpi->skor_akhir : null;
    $pengukuran = ($kpi && $kpi->unit_pengukuran_id) ? ($kpi->pengukuran_kpi ?? '') : '';
    $rasioSkor = ($bobot > 0 && $skorAkhir !== null)
        ? min(100, max(0, round(($skorAkhir / $bobot) * 100)))
        : 0;
    $barClass = $rasioSkor >= 90 ? 'bg-emerald-500' : ($rasioSkor > 0 ? 'bg-primary' : 'bg-muted-foreground/30');
@endphp

<x-card title="Hasil & Skor KPI" subtitle="Realisasi pencapaian dan kontribusi terhadap bobot" class="h-full">
    <x-slot:toolbar>
        <button type="button"
                onclick="openHasilKpiModal()"
                class="kt-btn kt-btn-outline kt-btn-xs">
            <i class="ki-filled ki-notepad-edit text-xs"></i>
            Ubah
        </button>
    </x-slot:toolbar>

    @if(!empty($kpi))
        <div class="flex flex-col justify-between h-full gap-4">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="rounded-lg border border-border bg-muted/20 p-3.5">
                    <div class="text-xs text-muted-foreground">Realisasi</div>
                    <div class="mt-1.5 text-xl font-semibold text-foreground tabular-nums whitespace-nowrap">
                        @if($kpi->realisasi !== null && $kpi->realisasi !== '')
                            {{ $kpi->realisasi }}<span class="text-xs font-normal text-muted-foreground ml-0.5">{{ $pengukuran }}</span>
                        @else
                            <span class="text-muted-foreground font-normal">—</span>
                        @endif
                    </div>
                </div>

                <div class="rounded-lg border border-border bg-muted/20 p-3.5">
                    <div class="text-xs text-muted-foreground">Skor</div>
                    <div class="mt-1.5 text-xl font-semibold text-foreground tabular-nums whitespace-nowrap">
                        @if($kpi->skor !== null && $kpi->skor !== '')
                            {{ number_format((float) $kpi->skor, 0, ',', '.') }}
                        @else
                            <span class="text-muted-foreground font-normal">—</span>
                        @endif
                    </div>
                </div>

                <div class="rounded-lg border border-border bg-accent/60 p-3.5">
                    <div class="text-xs text-muted-foreground">Skor Akhir</div>
                    <div class="mt-1.5 text-xl font-semibold text-primary tabular-nums whitespace-nowrap">
                        @if($skorAkhir !== null)
                            {{ number_format($skorAkhir, 1, ',', '.') }}
                            <span class="text-xs font-normal text-muted-foreground">/ {{ number_format($bobot, 0, ',', '.') }}</span>
                        @else
                            <span class="text-muted-foreground font-normal">—</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-1.5 pt-3 border-t border-border text-xs tabular-nums">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-secondary-foreground">Capaian terhadap Bobot</span>
                    <span class="font-semibold {{ $rasioSkor >= 90 ? 'text-emerald-600 dark:text-emerald-400' : 'text-foreground' }}">
                        {{ $rasioSkor }}%
                    </span>
                </div>
                <div class="h-2 rounded-full bg-muted overflow-hidden">
                    <div class="h-full rounded-full transition-all {{ $barClass }}" style="width: {{ $rasioSkor }}%"></div>
                </div>
                <span class="text-[11px] text-muted-foreground">
                    Skor akhir {{ $skorAkhir !== null ? number_format($skorAkhir, 1, ',', '.') : '0' }} dari bobot maksimal {{ number_format($bobot, 0, ',', '.') }}
                </span>
            </div>
        </div>
    @else
        <x-empty-state title="Data KPI tidak tersedia" />
    @endif
</x-card>
