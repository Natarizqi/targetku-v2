@php
    $bobotTotal = (float) ($kpi->bobotTotal ?? 0);
    $skorAkhir = (float) ($kpi->skorAkhir ?? 0);
    $bobotMeta = $filteredSingleInstansi
        ? ($bobotTotal == 100 ? 'Akumulasi bobot ideal (100%)' : 'Target ideal akumulasi bobot 100%')
        : 'Akumulasi lintas instansi (ideal 100%/instansi)';
    $tahunLabel = ($tahunAktif ?? date('Y')) === 'all' ? 'Semua Tahun' : 'Tahun ' . ($tahunAktif ?? date('Y'));
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <x-stat-card
        label="Total Indikator KPI"
        :value="number_format((int) ($totalKpi ?? 0), 0, ',', '.')"
        :meta="($totalArea ?? 0) . ' area kinerja · ' . $tahunLabel" />

    <x-stat-card
        label="Total Bobot KPI"
        :value="number_format($bobotTotal, 0, ',', '.') . '%'"
        :meta="$bobotMeta" />

    <x-stat-card
        label="Total Skor Akhir"
        :value="number_format($skorAkhir, 1, ',', '.')"
        :meta="'Rata-rata ' . number_format((float) ($rataSkorAkhir ?? 0), 1, ',', '.') . ' per indikator'"
        :accent="true" />

    <x-stat-card
        label="Cakupan Program Kerja"
        :value="($kpiTerhubung ?? 0) . ' / ' . ($totalKpi ?? 0)"
        :meta="($persenTerhubung ?? 0) . '% KPI sudah terhubung ke proker'" />
</div>
