@php
    $total = (int) ($statProgramKerja['totalProgramKerja'] ?? 0);
    $selesai = (int) ($statProgramKerja['selesai'] ?? 0);
    $berjalan = (int) ($statProgramKerja['berjalan'] ?? 0);
    $pending = (int) ($statProgramKerja['pending'] ?? 0);
    $nonaktif = (int) ($statProgramKerja['tidak_aktif'] ?? 0);
    $progress = (float) ($statProgramKerja['progress'] ?? 0);
    $metaTotal = "{$berjalan} berjalan · {$pending} pending" . ($nonaktif > 0 ? " · {$nonaktif} nonaktif" : '');
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <x-stat-card
        label="Total Program Kerja"
        :value="number_format($total, 0, ',', '.')"
        :meta="$metaTotal" />

    <x-stat-card
        label="Tingkat Penyelesaian"
        :value="$progress . '%'"
        :meta="$selesai . ' dari ' . $total . ' program kerja selesai'"
        :accent="true" />

    <x-stat-card
        label="Total Pagu Anggaran"
        :value="'Rp ' . number_format((float) ($totalPaguRaw ?? 0), 0, ',', '.')"
        :meta="'Rata-rata Rp ' . number_format((float) ($totalRataRaw ?? 0), 0, ',', '.') . ' / proker'" />

    <x-stat-card
        label="Total Realisasi Biaya"
        :value="'Rp ' . number_format((float) ($totalRealisasiRaw ?? 0), 0, ',', '.')"
        :meta="($persenSerapan ?? 0) . '% terserap dari total pagu'" />
</div>
