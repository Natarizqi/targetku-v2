<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title>Laporan Semua Program Kerja</title>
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
    <h2>Laporan Semua Program Kerja</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Program Kerja</th>
                <th>Instansi</th>
                <th>Leader</th>
                <th>Mulai</th>
                <th>Batas Waktu</th>
                <th class="num">Anggaran</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($programKerja as $idx => $item)
                <tr>
                    <td class="num">{{ $idx + 1 }}</td>
                    <td>{{ $item->nama_program_kerja }}</td>
                    <td>{{ $item->instansi->nama_instansi ?? '-' }}</td>
                    <td>{{ $item->leader->nama_lengkap ?? '-' }}</td>
                    <td>{{ $item->mulai_program_kerja_human }}</td>
                    <td>{{ $item->batas_waktu_human }}</td>
                    <td class="num">{{ $item->totalBiaya->totalBiayaFormatHuman ?? 'Rp 0,00' }}</td>
                    <td>{{ ucfirst($item->status_pengerjaan ?? '-') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
