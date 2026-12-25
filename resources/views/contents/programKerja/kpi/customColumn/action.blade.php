@php $prokerId = request()->route('programKerjaId'); @endphp
<x-action-buttons
    :editOnClick="'editKpiProker(' . $dataKpi->id . ')'"
    :deleteUrl="route('program-kerja.kpi.destroy', [$prokerId, $dataKpi->id])"
    deleteTable="#table_kpi_proker_tab" />
