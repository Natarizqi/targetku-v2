<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
    <x-stat-card
        label="Total Program Kerja"
        :value="number_format((int) ($statProgramKerja['totalProgramKerja'] ?? 0), 0, ',', '.')"
        :meta="($statProgramKerja['berjalan'] ?? 0) . ' berjalan · ' . ($statProgramKerja['pending'] ?? 0) . ' pending'" />

    <x-stat-card
        label="Selesai"
        :value="number_format((int) ($statProgramKerja['selesai'] ?? 0), 0, ',', '.')"
        :meta="($statProgramKerja['progress'] ?? 0) . '% dari total program kerja'"
        :accent="true" />

    <x-stat-card
        label="Total Anggaran"
        :value="$biayaProgramKerja['biayaTotal'] ?? 'Rp 0,00'"
        :meta="'Rata-rata ' . ($biayaProgramKerja['biayaRata'] ?? 'Rp 0,00')" />

    <x-stat-card
        label="Tidak Aktif"
        :value="number_format((int) ($statProgramKerja['tidak_aktif'] ?? 0), 0, ',', '.')"
        meta="Program kerja nonaktif" />
</div>
