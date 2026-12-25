<x-action-buttons
    :editOnClick="'editDataKpi(' . $dataKpi->id . ')'"
    :deleteUrl="route('data-kpi.destroy', $dataKpi->id)"
    deleteTable="#table_data_kpi" />
