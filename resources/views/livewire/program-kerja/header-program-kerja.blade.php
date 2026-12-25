<div>
    @if(!empty($programKerja))
        @php
            $id = $programKerja->id;
            $tabs = [
                ['label' => 'Ringkasan', 'route' => 'program-kerja.lihat.index'],
                ['label' => 'Pekerjaan', 'route' => 'program-kerja.pekerjaan.index'],
                ['label' => 'Aktifitas', 'route' => 'program-kerja.aktifitas.index'],
                ['label' => 'Anggaran', 'route' => 'program-kerja.biaya.index'],
                ['label' => 'Dokumen', 'route' => 'program-kerja.dokumen.index'],
                ['label' => 'KPI', 'route' => 'program-kerja.kpi.index'],
                ['label' => 'Unit Kerja', 'route' => 'program-kerja.unit-kerja.index'],
                ['label' => 'Pengaturan', 'route' => 'program-kerja.pengaturan.index'],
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

                <div class="flex flex-wrap items-center gap-6 text-xs text-secondary-foreground pt-1">
                    <div>
                        <span class="text-muted-foreground">Periode:</span>
                        <span class="font-medium text-foreground tabular-nums">{{ $programKerja->mulai_program_kerja_human }} – {{ $programKerja->batas_waktu_human }}</span>
                    </div>
                    <div>
                        <span class="text-muted-foreground">Total Pekerjaan:</span>
                        <span class="font-medium text-foreground tabular-nums">{{ $programKerja->pekerjaan_count ?? 0 }}</span>
                    </div>
                    <div>
                        <span class="text-muted-foreground">Anggaran:</span>
                        <span class="font-medium text-foreground tabular-nums">{{ $programKerja->totalBiaya->totalBiayaFormatHuman ?? 'Rp 0,00' }}</span>
                    </div>
                </div>
            </div>

            <div class="px-5 border-t border-border overflow-x-auto">
                <nav class="flex items-center gap-6 -mb-px text-sm">
                    @foreach($tabs as $tab)
                        @if(Route::has($tab['route']))
                            @php $active = request()->routeIs($tab['route']); @endphp
                            <a href="{{ route($tab['route'], $id) }}"
                               class="py-3 border-b-2 whitespace-nowrap transition-colors {{ $active ? 'border-primary text-primary font-medium' : 'border-transparent text-secondary-foreground hover:text-foreground' }}">
                                {{ $tab['label'] }}
                            </a>
                        @endif
                    @endforeach
                </nav>
            </div>
        </div>
    @endif
</div>
