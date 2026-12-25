<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <x-stat-card
        label="Total Bobot KPI"
        :value="number_format((float) ($kpi->bobotTotal ?? 0), 1, ',', '.') . '%'"
        meta="Target ideal akumulasi bobot adalah 100%" />

    <x-stat-card
        label="Total Skor Akhir"
        :value="number_format((float) ($kpi->skorAkhir ?? 0), 1, ',', '.')"
        meta="Akumulasi skor akhir seluruh indikator tahun terpilih"
        :accent="true" />
</div>
