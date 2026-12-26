<div class="inline-flex items-center gap-1 whitespace-nowrap">
    <a href="{{ route('data-kpi.detail.index', $dataKpi->id) }}"
       class="kt-btn kt-btn-outline kt-btn-xs"
       title="Lihat detail & input realisasi KPI">
        Detail
    </a>
    <x-action-buttons
        :editOnClick="'editDataKpi(' . $dataKpi->id . ')'"
        :deleteUrl="route('data-kpi.destroy', $dataKpi->id)"
        deleteTable="#table_data_kpi" />
</div>
