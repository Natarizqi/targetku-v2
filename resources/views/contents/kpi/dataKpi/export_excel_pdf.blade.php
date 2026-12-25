<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title>Laporan Data KPI {{ $tahun ? 'Tahun ' . $tahun : '' }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #1e293b; }
        h2 { margin: 0 0 8px 0; font-size: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background-color: #f1f5f9; font-weight: bold; }
        .num { text-align: right; }
    </style>
</head>
<body>
    <h2>Laporan Data KPI {{ $tahun ? 'Tahun ' . $tahun : '' }}</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama KPI</th>
                <th>Instansi</th>
                <th>Tahun</th>
                <th class="num">Target</th>
                <th class="num">Bobot (%)</th>
                <th class="num">Realisasi</th>
                <th class="num">Skor</th>
                <th class="num">Skor Akhir</th>
                <th class="num">Jumlah Proker</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dataKpi as $idx => $item)
                <tr>
                    <td class="num">{{ $idx + 1 }}</td>
                    <td>{{ $item->namaKpi ? $item->namaKpi->nama : $item->nama }}</td>
                    <td>{{ $item->instansi->nama_instansi ?? '-' }}</td>
                    <td class="num">{{ $item->tahun }}</td>
                    <td class="num">{{ $item->pembanding_kpi ?? '' }} {{ $item->target }} {{ $item->pengukuran_kpi ?? '' }}</td>
                    <td class="num">{{ $item->bobot }}</td>
                    <td class="num">{{ $item->realisasi ?? '-' }}</td>
                    <td class="num">{{ $item->skor ?? '-' }}</td>
                    <td class="num">{{ $item->skor_akhir ?? '-' }}</td>
                    <td class="num">{{ $item->totalProgramKerja ?? 0 }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
