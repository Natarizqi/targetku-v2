@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $isAdmin = ($user->user_type ?? '') === 'App\Models\Admin';
        $totalProker = (int) ($statProgramKerja['totalProgramKerja'] ?? 0);
        $berjalan = (int) ($statProgramKerja['berjalan'] ?? 0);
        $pending = (int) ($statProgramKerja['pending'] ?? 0);
        $selesai = (int) ($statProgramKerja['selesai'] ?? 0);
        $tidakAktif = (int) ($statProgramKerja['tidak_aktif'] ?? 0);
        $progressPct = $statProgramKerja['progress'] ?? 0;
    @endphp

    <x-page-header
        title="Dashboard"
        subtitle="Ringkasan program kerja, progres pekerjaan, dan anggaran tahun {{ date('Y') }}">
        <x-slot:actions>
            @if(Route::has('program-kerja.semua.index'))
                <a href="{{ route('program-kerja.semua.index') }}" class="kt-btn kt-btn-outline kt-btn-sm">
                    <i class="ki-filled ki-briefcase text-sm"></i>
                    Semua Program Kerja
                </a>
            @endif
            @if(Route::has('data-kpi.index'))
                <a href="{{ route('data-kpi.index') }}" class="kt-btn kt-btn-primary kt-btn-sm">
                    <i class="ki-filled ki-chart-line-up text-sm"></i>
                    Data KPI
                </a>
            @endif
        </x-slot:actions>
    </x-page-header>

    {{-- Row 1: Key Metrics --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">
        <x-stat-card
            label="Total Program Kerja"
            :value="number_format($totalProker, 0, ',', '.')"
            :meta="$berjalan . ' berjalan · ' . $selesai . ' selesai · ' . $pending . ' pending'" />

        <x-stat-card
            label="Tingkat Penyelesaian"
            :value="$progressPct . '%'"
            :meta="$selesai . ' dari ' . $totalProker . ' program kerja selesai'"
            :accent="true" />

        <x-stat-card
            label="Total Anggaran Program Kerja"
            :value="$biayaProgramKerja['biayaTotal'] ?? 'Rp 0,00'"
            :meta="'Rata-rata ' . ($biayaProgramKerja['biayaRata'] ?? 'Rp 0,00')" />

        @if($isAdmin)
            <x-stat-card
                label="Total Instansi Aktif"
                :value="number_format($semuaInstansi['jumlahInstansi'] ?? 0, 0, ',', '.')"
                meta="Terdaftar dan aktif di platform" />
        @else
            <x-stat-card
                label="Total SDM Manajemen"
                :value="number_format($semuaManajemen['jumlahManajemen'] ?? 0, 0, ',', '.')"
                meta="Anggota manajemen aktif" />
        @endif
    </div>

    {{-- Row 2: Main Chart (8 cols) + Top Program Kerja (4 cols) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-6">
        <div class="lg:col-span-8">
            <x-card title="Distribusi Status Program Kerja" subtitle="Sebaran status program kerja tahun {{ date('Y') }}">
                <div id="dashboard_proker_chart" class="min-h-[260px]"></div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-4 mt-4 border-t border-border">
                    <div class="flex flex-col gap-0.5">
                        <span class="text-xs text-muted-foreground">Berjalan</span>
                        <span class="text-base font-medium text-mono tabular-nums">{{ $berjalan }}</span>
                    </div>
                    <div class="flex flex-col gap-0.5">
                        <span class="text-xs text-muted-foreground">Selesai</span>
                        <span class="text-base font-medium text-mono tabular-nums">{{ $selesai }}</span>
                    </div>
                    <div class="flex flex-col gap-0.5">
                        <span class="text-xs text-muted-foreground">Pending</span>
                        <span class="text-base font-medium text-mono tabular-nums">{{ $pending }}</span>
                    </div>
                    <div class="flex flex-col gap-0.5">
                        <span class="text-xs text-muted-foreground">Tidak Aktif</span>
                        <span class="text-base font-medium text-mono tabular-nums">{{ $tidakAktif }}</span>
                    </div>
                </div>
            </x-card>
        </div>

        <div class="lg:col-span-4">
            <x-card title="Program Kerja Anggaran Terbesar" subtitle="Prioritas alokasi biaya tertinggi" class="h-full">
                @if(!empty($topProgramKerja))
                    @php
                        $topTotal = (int) ($topProgramKerja->totalPekerjaan ?? 0);
                        $topDone = (int) ($topProgramKerja->totalSelesai ?? 0);
                        $topPct = $topTotal > 0 ? round(($topDone / $topTotal) * 100) : 0;
                    @endphp
                    <div class="flex flex-col gap-4">
                        <div>
                            <div class="text-base font-medium text-mono leading-snug">
                                {{ $topProgramKerja->nama_program_kerja }}
                            </div>
                            <div class="mt-1 text-xs text-muted-foreground">
                                Leader: {{ $topProgramKerja->leader->nama_lengkap ?? '-' }}
                            </div>
                        </div>

                        <div class="rounded-lg border border-border p-3.5 bg-muted/20 flex flex-col gap-1">
                            <span class="text-xs text-muted-foreground">Total Anggaran</span>
                            <span class="text-lg font-medium text-mono tabular-nums">
                                Rp {{ number_format((float) ($topProgramKerja->biayaPekerjaan ?? 0), 2, ',', '.') }}
                            </span>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-secondary-foreground">Progres Pekerjaan</span>
                                <span class="font-medium text-mono tabular-nums">{{ $topDone }}/{{ $topTotal }} ({{ $topPct }}%)</span>
                            </div>
                            <div class="h-2 rounded-full bg-muted overflow-hidden">
                                <div class="h-full bg-primary rounded-full" style="width: {{ $topPct }}%"></div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-xs text-secondary-foreground pt-2 border-t border-border">
                            <span>Anggota terlibat</span>
                            <span class="font-medium text-mono tabular-nums">{{ $topProgramKerja->jumlahManajemen ?? 0 }} orang</span>
                        </div>

                        @if(Route::has('program-kerja.lihat.index'))
                            <a href="{{ route('program-kerja.lihat.index', $topProgramKerja->id) }}" class="kt-btn kt-btn-outline kt-btn-sm w-full justify-center">
                                Lihat Detail Program Kerja
                            </a>
                        @endif
                    </div>
                @else
                    <x-empty-state
                        icon="ki-filled ki-briefcase"
                        title="Belum ada program kerja"
                        description="Data program kerja dengan anggaran terbesar akan tampil di sini." />
                @endif
            </x-card>
        </div>
    </div>

    {{-- Row 3: Running Projects Table (7 cols) + Secondary Ranked List (5 cols) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-7">
            <x-card title="Program Kerja Berjalan" subtitle="Urutan berdasarkan batas waktu terdekat" bodyClass="p-0">
                @if(!empty($prokerBerjalan) && $prokerBerjalan->isNotEmpty())
                    <div class="kt-scrollable-x-auto">
                        <table class="kt-table align-middle text-sm w-full">
                            <thead>
                                <tr class="border-b border-border bg-muted/30 text-xs text-secondary-foreground">
                                    <th class="py-3 px-4 font-medium text-left">Program Kerja</th>
                                    <th class="py-3 px-4 font-medium text-left">Batas Waktu</th>
                                    <th class="py-3 px-4 font-medium text-right">Progres</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border">
                                @foreach($prokerBerjalan->take(8) as $proker)
                                    @php
                                        $tPekerjaan = (int) ($proker->totalPekerjaan ?? 0);
                                        $tSelesai = (int) ($proker->totalSelesai ?? 0);
                                        $pct = $tPekerjaan > 0 ? round(($tSelesai / $tPekerjaan) * 100) : 0;
                                    @endphp
                                    <tr class="hover:bg-accent/40 transition-colors">
                                        <td class="py-3 px-4">
                                            <a href="{{ route('program-kerja.lihat.index', $proker->id) }}" class="font-medium text-foreground hover:text-primary transition-colors">
                                                {{ $proker->nama_program_kerja }}
                                            </a>
                                            <div class="text-xs text-muted-foreground mt-0.5">
                                                {{ $proker->leader->nama_lengkap ?? '-' }}
                                                @if($isAdmin && $proker->instansi)
                                                    · {{ $proker->instansi->nama_instansi }}
                                                @endif
                                            </div>
                                        </td>
                                        <td class="py-3 px-4 text-xs text-secondary-foreground whitespace-nowrap tabular-nums">
                                            {{ $proker->batas_waktu_human }}
                                        </td>
                                        <td class="py-3 px-4 text-right whitespace-nowrap tabular-nums">
                                            <span class="text-xs font-medium text-mono">{{ $pct }}%</span>
                                            <span class="text-xs text-muted-foreground">({{ $tSelesai }}/{{ $tPekerjaan }})</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <x-empty-state
                        icon="ki-filled ki-calendar-tick"
                        title="Tidak ada program kerja berjalan"
                        description="Program kerja berstatus berjalan akan ditampilkan pada daftar ini." />
                @endif
            </x-card>
        </div>

        <div class="lg:col-span-5">
            @if($isAdmin)
                <x-card title="Ringkasan Instansi" subtitle="Jumlah program kerja dan SDM per instansi" bodyClass="p-0">
                    @if(!empty($topInstansi) && $topInstansi->isNotEmpty())
                        <div class="divide-y divide-border">
                            @foreach($topInstansi as $instansi)
                                <div class="px-5 py-3.5 flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="text-sm font-medium text-foreground truncate">{{ $instansi->nama_instansi }}</div>
                                        <div class="text-xs text-muted-foreground">{{ $instansi->jumlahManajemen ?? 0 }} SDM manajemen</div>
                                    </div>
                                    <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-secondary tabular-nums shrink-0">
                                        {{ $instansi->jumlahProgramKerja ?? 0 }} proker
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <x-empty-state
                            icon="ki-filled ki-bank"
                            title="Belum ada instansi terdaftar"
                            description="Data instansi aktif akan tampil di sini." />
                    @endif
                </x-card>
            @else
                <x-card title="Pekerjaan Sedang Dikerjakan" subtitle="Tugas berstatus on progress" bodyClass="p-0">
                    @if(!empty($pekerjaanDikerjakan) && $pekerjaanDikerjakan->isNotEmpty())
                        <div class="divide-y divide-border">
                            @foreach($pekerjaanDikerjakan as $item)
                                <div class="px-5 py-3.5 flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="text-sm font-medium text-foreground truncate">{{ $item->judul }}</div>
                                        <div class="text-xs text-muted-foreground truncate">
                                            {{ $item->programKerja->nama_program_kerja ?? '-' }}
                                        </div>
                                    </div>
                                    <span class="text-xs text-secondary-foreground whitespace-nowrap tabular-nums shrink-0">
                                        {{ $item->batas_waktu_human }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <x-empty-state
                            icon="ki-filled ki-check-squared"
                            title="Belum ada pekerjaan berjalan"
                            description="Daftar pekerjaan dengan status sedang dikerjakan akan tampil di sini." />
                    @endif
                </x-card>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const chartEl = document.getElementById('dashboard_proker_chart');
    if (!chartEl || typeof ApexCharts === 'undefined') return;

    const isDark = document.documentElement.classList.contains('dark');
    const labelColor = isDark ? '#7F8FAD' : '#6B7894';
    const gridColor = isDark ? 'rgba(36, 49, 78, 0.7)' : 'rgba(226, 231, 240, 0.9)';

    const options = {
        chart: {
            type: 'bar',
            height: 250,
            toolbar: { show: false },
            fontFamily: 'Inter, sans-serif',
        },
        series: [{
            name: 'Jumlah Program Kerja',
            data: [{{ $berjalan }}, {{ $selesai }}, {{ $pending }}, {{ $tidakAktif }}],
        }],
        xaxis: {
            categories: ['Berjalan', 'Selesai', 'Pending', 'Tidak Aktif'],
            axisBorder: { show: false },
            axisTicks: { show: false },
            labels: {
                style: { fontSize: '12px', colors: labelColor },
            },
        },
        yaxis: {
            labels: {
                style: { fontSize: '12px', colors: labelColor },
                formatter: (val) => Math.round(val),
            },
        },
        plotOptions: {
            bar: {
                borderRadius: 6,
                columnWidth: '42%',
                distributed: true,
            },
        },
        colors: isDark
            ? ['#5E81D6', '#34D399', '#F5B818', '#64748B']
            : ['#283860', '#15803D', '#F5B818', '#94A3B8'],
        legend: { show: false },
        dataLabels: { enabled: false },
        grid: {
            borderColor: gridColor,
            strokeDashArray: 4,
        },
    };

    const chart = new ApexCharts(chartEl, options);
    chart.render();
});
</script>
@endpush
