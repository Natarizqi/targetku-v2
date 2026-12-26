@extends('layouts.app')

@section('title', 'Detail KPI')

@section('content')
    @if($kpi)
        @php
            $judulKpi = $kpi->namaKpi ? $kpi->namaKpi->nama : $kpi->nama;
            $areaLabel = $kpi->areaKinerjaUtama?->nama ?? ($kpi->area_kinerja && $kpi->area_kinerja !== '-' ? $kpi->area_kinerja : null);
            $pengukuran = $kpi->unit_pengukuran_id ? ($kpi->pengukuran_kpi ?? '') : '';
            $pembanding = $kpi->pembanding_id ? ($kpi->pembanding_kpi ?? '') : '';
            $targetText = trim(($pembanding ? $pembanding . ' ' : '') . ($kpi->target ?? '-') . ($pengukuran ? ' ' . $pengukuran : ''));
        @endphp

        <div class="flex flex-col gap-3 mb-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="flex flex-col gap-2 min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        @if($areaLabel)
                            <span class="kt-badge kt-badge-outline kt-badge-sm">{{ $areaLabel }}</span>
                        @endif
                        <span class="kt-badge kt-badge-light kt-badge-primary kt-badge-sm tabular-nums">Tahun {{ $kpi->tahun }}</span>
                        @if($kpi->instansi?->nama_instansi)
                            <span class="text-xs text-muted-foreground inline-flex items-center gap-1">
                                <i class="ki-filled ki-office-bag text-xs"></i>
                                {{ $kpi->instansi->nama_instansi }}
                            </span>
                        @endif
                    </div>

                    <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-foreground leading-snug">
                        {{ $judulKpi }}
                    </h1>

                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-secondary-foreground tabular-nums">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="text-muted-foreground">Target:</span>
                            <strong class="font-semibold text-foreground">{{ $targetText }}</strong>
                        </span>
                        <span class="text-border">|</span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="text-muted-foreground">Bobot:</span>
                            <strong class="font-semibold text-foreground">{{ number_format((float) ($kpi->bobot ?? 0), 0, ',', '.') }}%</strong>
                        </span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                    <a href="{{ route('data-kpi.index') }}" class="kt-btn kt-btn-outline kt-btn-sm">
                        <i class="ki-filled ki-left text-xs"></i>
                        Kembali
                    </a>
                    <a href="{{ route('program-kerja.rencana-terpadu.index', ['kpi_id' => $kpi->id]) }}"
                       class="kt-btn kt-btn-outline kt-btn-sm">
                        <i class="ki-filled ki-abstract-26 text-sm text-primary"></i>
                        Rencana Terpadu
                    </a>
                    <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openHasilKpiModal()">
                        <i class="ki-filled ki-notepad-edit text-sm"></i>
                        Input Realisasi &amp; Skor
                    </button>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-6 items-stretch">
            <div class="lg:col-span-5 flex flex-col">
                @livewire('kpi.hasil-kpi', ['kpiId' => $kpi->id])
            </div>
            <div class="lg:col-span-7 flex flex-col">
                @livewire('kpi.detail-program-kerja', ['kpiId' => $kpi->id])
            </div>
        </div>

        <x-datatable-card
            title="Program Kerja Terkait KPI"
            subtitle="Daftar program kerja yang mendukung pencapaian indikator KPI ini"
            tableId="table_kpi_proker">
            <x-slot:toolbar>
                <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" onclick="openAddProkerKpiModal()">
                    <i class="ki-filled ki-plus text-sm"></i>
                    Hubungkan Program Kerja
                </button>
            </x-slot:toolbar>
            <x-slot:thead>
                <tr>
                    <th>Program Kerja</th>
                    <th>Periode</th>
                    <th>Progres Pekerjaan</th>
                    <th>Realisasi &amp; Pagu</th>
                    <th class="w-[96px] text-right">Aksi</th>
                </tr>
            </x-slot:thead>
        </x-datatable-card>

        @include('contents.kpi.detailKpi.modals.hasil')
        @include('contents.kpi.detailKpi.modals.programKerja')
    @else
        <x-empty-state title="Data KPI tidak ditemukan" />
    @endif
@endsection

@if($kpi)
@push('scripts')
    @include('contents.kpi.detailKpi.js.datatable')
    @include('contents.kpi.detailKpi.js.hasil')
    @include('contents.kpi.detailKpi.js.programKerja')
@endpush
@endif
