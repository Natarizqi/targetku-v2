<x-action-buttons
    :editOnClick="'editNamaKpi(' . $namaKpi->id . ')'"
    :deleteUrl="route('area-kinerja-utama.nama-kpi.destroy', [$namaKpi->area_kinerja_utama_id, $namaKpi->id])"
    deleteTable="#table_nama_kpi" />
