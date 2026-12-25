<x-action-buttons
    :editOnClick="'editProker(' . $programKerja->id . ')'"
    :deleteUrl="route('program-kerja.semua.destroy', $programKerja->id)"
    deleteTable="#table_semua_proker" />
