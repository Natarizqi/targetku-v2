<div>
    @if(!empty($programKerja))
        @php
            $id = $programKerja->id;
            $totalPekerjaan = (int) ($programKerja->pekerjaan_count ?? 0);
            $selesaiPekerjaan = (int) ($programKerja->pekerjaan_selesai_count ?? 0);
            $progressPct = $totalPekerjaan > 0 ? round(($selesaiPekerjaan / $totalPekerjaan) * 100) : 0;

            $tabs = [
                ['label' => 'Ringkasan', 'route' => 'program-kerja.lihat.index', 'count' => null],
                ['label' => 'Pekerjaan', 'route' => 'program-kerja.pekerjaan.index', 'count' => $totalPekerjaan],
                ['label' => 'Anggota', 'route' => 'program-kerja.anggota.index', 'count' => (int) ($anggotaCount ?? 0)],
                ['label' => 'Aktifitas', 'route' => 'program-kerja.aktifitas.index', 'count' => null],
                ['label' => 'Anggaran', 'route' => 'program-kerja.biaya.index', 'count' => null],
                ['label' => 'Dokumen', 'route' => 'program-kerja.dokumen.index', 'count' => (int) ($dokumenCount ?? 0)],
                ['label' => 'KPI', 'route' => 'program-kerja.kpi.index', 'count' => (int) ($programKerja->kpi_count ?? 0)],
                ['label' => 'Unit Kerja', 'route' => 'program-kerja.unit-kerja.index', 'count' => (int) ($programKerja->unit_kerja_count ?? 0)],
                ['label' => 'Pengaturan', 'route' => 'program-kerja.pengaturan.index', 'count' => null],
            ];
        @endphp

        <div class="kt-card mb-6 overflow-hidden">
            <div class="p-5 flex flex-col gap-4">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="flex flex-col gap-1.5 min-w-0">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h1 class="text-xl font-medium text-mono">{{ $programKerja->nama_program_kerja }}</h1>
                            {!! $programKerja->status_pengerjaan_human !!}
                            {!! $programKerja->status_terlambat !!}
                        </div>
                        @if($programKerja->deskripsi)
                            <p class="text-sm text-secondary-foreground max-w-3xl">{{ $programKerja->deskripsi }}</p>
                        @endif
                    </div>

                    <a href="{{ route('program-kerja.semua.index') }}" class="kt-btn kt-btn-outline kt-btn-sm shrink-0">
                        <i class="ki-filled ki-left text-xs"></i>
                        Semua Program Kerja
                    </a>
                </div>

                <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-xs text-secondary-foreground pt-1">
                    <div>
                        <span class="text-muted-foreground">Periode:</span>
                        <span class="font-medium text-foreground tabular-nums">{{ $programKerja->mulai_program_kerja_human }} – {{ $programKerja->batas_waktu_human }}</span>
                    </div>
                    <div>
                        <span class="text-muted-foreground">Pekerjaan:</span>
                        <span class="font-medium text-foreground tabular-nums">{{ $selesaiPekerjaan }} / {{ $totalPekerjaan }} selesai</span>
                    </div>
                    <div>
                        <span class="text-muted-foreground">Anggaran:</span>
                        <span class="font-medium text-foreground tabular-nums">{{ $programKerja->totalBiaya->totalBiayaFormatHuman ?? 'Rp 0,00' }}</span>
                    </div>
                    <div class="flex items-center gap-2 min-w-[160px]">
                        <div class="w-24 h-1.5 rounded-full bg-muted overflow-hidden">
                            <div class="h-full bg-primary rounded-full transition-all" style="width: {{ $progressPct }}%"></div>
                        </div>
                        <span class="font-semibold text-foreground tabular-nums">{{ $progressPct }}%</span>
                    </div>
                </div>
            </div>

            <div class="px-5 border-t border-border overflow-x-auto">
                <nav class="flex items-center gap-5 -mb-px text-sm">
                    @foreach($tabs as $tab)
                        @if(Route::has($tab['route']))
                            @php $active = request()->routeIs($tab['route']); @endphp
                            <a href="{{ route($tab['route'], $id) }}"
                               class="py-3 border-b-2 whitespace-nowrap inline-flex items-center gap-1.5 transition-colors {{ $active ? 'border-primary text-primary font-medium' : 'border-transparent text-secondary-foreground hover:text-foreground' }}">
                                <span>{{ $tab['label'] }}</span>
                                @if($tab['count'] !== null)
                                    <span class="kt-badge kt-badge-xs kt-badge-light {{ $active ? 'kt-badge-primary' : 'kt-badge-secondary' }} tabular-nums">{{ $tab['count'] }}</span>
                                @endif
                            </a>
                        @endif
                    @endforeach
                </nav>
            </div>
        </div>
    @endif
</div>
