<!DOCTYPE html>
<html>

<head>
    <title>Laporan Monev Aktifitas</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid black;
            padding: 5px;
        }

        th {
            background-color: #d9edf7;
            font-weight: bold;
            text-align: center;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>

<body>
    <h2 style="text-align: center;">Laporan Monev Aktifitas</h2>
    <p style="text-align: center;">Tanggal: {{ $tanggal }}</p>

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
                <th>Progress (%)</th>
                <th>Total</th>
                <th>Dikerjakan</th>
                <th>Selesai</th>
                <th>Terlambat</th>
                <th>Daftar Tunggu</th>
                <th>Ditunda</th>
                <th>Progress (%)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($dataManajemen as $index => $manajemen)
                @php
                    $progressProker = $manajemen->totalLeaderProgramKerja == 0 ? 0 : round(($manajemen->programKerjaSelesai / $manajemen->totalLeaderProgramKerja) * 100, 1);
                    $progressPekerjaan = $manajemen->totalPekerjaan == 0 ? 0 : round(($manajemen->totalPekerjaanSelesai / $manajemen->totalPekerjaan) * 100, 1);
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $manajemen->nama_lengkap }}</td>
                    <td>{{ $manajemen->jabatan }}</td>
                    <td class="text-center">{{ $manajemen->totalLeaderProgramKerja }}</td>
                    <td class="text-center">{{ $manajemen->programKerjaBerjalan }}</td>
                    <td class="text-center">{{ $manajemen->programKerjaSelesai }}</td>
                    <td class="text-center">{{ $manajemen->programKerjaTerlambat }}</td>
                    <td class="text-center">{{ $manajemen->programKerjaPending }}</td>
                    <td class="text-center">{{ $manajemen->programKerjaTidakAktif }}</td>
                    <td class="text-center">{{ $progressProker }}%</td>
                    <td class="text-center">{{ $manajemen->totalPekerjaan }}</td>
                    <td class="text-center">{{ $manajemen->totalPekerjaanDikerjakan }}</td>
                    <td class="text-center">{{ $manajemen->totalPekerjaanSelesai }}</td>
                    <td class="text-center">{{ $manajemen->totalPekerjaanTerlambat }}</td>
                    <td class="text-center">{{ $manajemen->totalPekerjaanDaftartunggu }}</td>
                    <td class="text-center">{{ $manajemen->totalPekerjaanDitunda }}</td>
                    <td class="text-center">{{ $progressPekerjaan }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
