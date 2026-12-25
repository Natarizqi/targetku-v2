<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title>Laporan Program Kerja</title>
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
    <h2>Laporan Program Kerja</h2>
    <p class="sub">Periode: {{ $tanggal ?? '-' }}</p>

    <table>
        <thead>
            <tr>
                <th class="center">No</th>
                <th>Program Kerja</th>
                <th>Instansi</th>
                <th>Leader</th>
                <th>KPI</th>
                <th>Periode</th>
                <th class="num">Anggaran</th>
                <th class="num">Realisasi</th>
                <th class="center">Pekerjaan</th>
                <th class="center">Progres</th>
            </tr>
        </thead>
        <tbody>
            @forelse($programKerja as $idx => $item)
                @php
                    $anggaran = hitungAnggaranAktifitas($item);
                    $progres = progressPekerjaanAktifitas($item);
                    $kpiNama = $item->kpi->isNotEmpty() ? ($item->kpi[0]->namaKpi?->nama ?? $item->kpi[0]->nama) : '-';
                @endphp
                <tr>
                    <td class="center">{{ $idx + 1 }}</td>
                    <td>{{ $item->nama_program_kerja }}</td>
                    <td>{{ $item->instansi?->nama_instansi ?? '-' }}</td>
                    <td>{{ $item->leader?->nama_lengkap ?? '-' }}</td>
                    <td>{{ $kpiNama }}</td>
                    <td>{{ $item->mulai_program_kerja_human }} - {{ $item->batas_waktu_human }}</td>
                    <td class="num">{{ $item->totalBiaya?->totalBiayaFormatHuman ?? 'Rp 0,00' }}</td>
                    <td class="num">{{ $anggaran['biayaPekerjaan'] }} ({{ $anggaran['biayaDigunakan'] }}%)</td>
                    <td class="center">{{ $item->selesai ?? 0 }}/{{ $item->semuaPekerjaan ?? 0 }}</td>
                    <td class="center">{{ $progres }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="center">Tidak ada data program kerja pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
