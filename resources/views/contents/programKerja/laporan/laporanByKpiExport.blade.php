<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title>Laporan KPI</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; color: #1e293b; }
        h2 { margin: 0 0 4px 0; font-size: 14px; text-align: center; }
        .sub { margin: 0 0 12px 0; font-size: 10px; text-align: center; color: #64748b; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 5px 7px; text-align: left; }
        th { background-color: #f1f5f9; font-weight: bold; }
        .num { text-align: right; }
        .center { text-align: center; }
    </style>
</head>
<body>
    <h2>Laporan Pencapaian KPI</h2>
    <p class="sub">
        Instansi: {{ $instansi?->nama_instansi ?? 'Semua Instansi' }} &middot; Tahun: {{ $tahun ?: 'Semua Tahun' }}
    </p>

    @php $kpiModel = new \App\Models\DataKpi(); @endphp

    <table>
        <thead>
            <tr>
                <th class="center">No</th>
                <th>Area Kinerja Utama</th>
                <th>Nama KPI</th>
                <th class="center">Tahun</th>
                <th class="center">Program Kerja</th>
                <th class="center">Progres KPI</th>
                <th class="num">Total Anggaran</th>
                <th class="num">Realisasi Biaya</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kpi as $idx => $row)
                @php
                    $prog = $kpiModel->progressKpi($row->totalProgramKerja, $row->programKerjaSelesai);
                    $biaya = $kpiModel->totalBiayaKpi($row->programKerja);
                @endphp
                <tr>
                    <td class="center">{{ $idx + 1 }}</td>
                    <td>{{ $row->areaKinerjaUtama?->nama ?? $row->area_kinerja }}</td>
                    <td>{{ $row->namaKpi?->nama ?? $row->nama }}</td>
                    <td class="center">{{ $row->tahun }}</td>
                    <td class="center">{{ $row->programKerjaSelesai ?? 0 }}/{{ $row->totalProgramKerja ?? 0 }}</td>
                    <td class="center">{{ $prog }}%</td>
                    <td class="num">{{ $biaya['totalBiaya'] }}</td>
                    <td class="num">{{ $biaya['biayaPekerjaan'] }} ({{ $biaya['biayaDigunakan'] }}%)</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="center">Tidak ada data KPI.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
