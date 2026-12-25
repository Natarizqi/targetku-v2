<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title>Laporan Monev Aktifitas</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; color: #1e293b; }
        h2 { margin: 0 0 4px 0; font-size: 14px; text-align: center; }
        .sub { margin: 0 0 12px 0; font-size: 10px; text-align: center; color: #64748b; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 5px 6px; }
        th { background-color: #f1f5f9; font-weight: bold; text-align: center; }
        .num { text-align: center; }
    </style>
</head>
<body>
    <h2>Laporan Monev Aktifitas</h2>
    <p class="sub">Periode: {{ $tanggal ?? '-' }}</p>

    <table>
        <thead>
            <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Nama Lengkap</th>
                <th rowspan="2">Jabatan</th>
                <th colspan="7">Program Kerja</th>
                <th colspan="7">Pekerjaan</th>
            </tr>
            <tr>
                <th>Total</th>
                <th>Berjalan</th>
                <th>Selesai</th>
                <th>Terlambat</th>
                <th>Pending</th>
                <th>Tidak Aktif</th>
                <th>Progres</th>
                <th>Total</th>
                <th>Dikerjakan</th>
                <th>Selesai</th>
                <th>Terlambat</th>
                <th>Tunggu</th>
                <th>Ditunda</th>
                <th>Progres</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dataManajemen as $idx => $m)
                @php
                    $progProker = ($m->totalLeaderProgramKerja ?? 0) > 0 ? round(($m->programKerjaSelesai / $m->totalLeaderProgramKerja) * 100, 1) : 0;
                    $progPekerjaan = ($m->totalPekerjaan ?? 0) > 0 ? round(($m->totalPekerjaanSelesai / $m->totalPekerjaan) * 100, 1) : 0;
                @endphp
                <tr>
                    <td class="num">{{ $idx + 1 }}</td>
                    <td>{{ $m->nama_lengkap }}</td>
                    <td>{{ $m->jabatan ?? '-' }}</td>
                    <td class="num">{{ $m->totalLeaderProgramKerja ?? 0 }}</td>
                    <td class="num">{{ $m->programKerjaBerjalan ?? 0 }}</td>
                    <td class="num">{{ $m->programKerjaSelesai ?? 0 }}</td>
                    <td class="num">{{ $m->programKerjaTerlambat ?? 0 }}</td>
                    <td class="num">{{ $m->programKerjaPending ?? 0 }}</td>
                    <td class="num">{{ $m->programKerjaTidakAktif ?? 0 }}</td>
                    <td class="num">{{ $progProker }}%</td>
                    <td class="num">{{ $m->totalPekerjaan ?? 0 }}</td>
                    <td class="num">{{ $m->totalPekerjaanDikerjakan ?? 0 }}</td>
                    <td class="num">{{ $m->totalPekerjaanSelesai ?? 0 }}</td>
                    <td class="num">{{ $m->totalPekerjaanTerlambat ?? 0 }}</td>
                    <td class="num">{{ $m->totalPekerjaanDaftartunggu ?? 0 }}</td>
                    <td class="num">{{ $m->totalPekerjaanDitunda ?? 0 }}</td>
                    <td class="num">{{ $progPekerjaan }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="17" class="num">Tidak ada data pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
