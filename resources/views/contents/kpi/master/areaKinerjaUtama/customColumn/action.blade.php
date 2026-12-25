<x-action-buttons
    :editOnClick="'editAku(' . $areaKinerjaUtama->id . ')'"
    :deleteUrl="route('area-kinerja-utama.destroy', $areaKinerjaUtama->id)"
    deleteTable="#table_aku" />
