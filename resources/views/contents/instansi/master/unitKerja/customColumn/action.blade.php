<x-action-buttons
    :editOnClick="'editUnitKerja(' . $unitKerja->id . ')'"
    :deleteUrl="route('data-pegawai.unit-kerja.destroy', $unitKerja->id)"
    deleteTable="#table_unit_kerja" />
