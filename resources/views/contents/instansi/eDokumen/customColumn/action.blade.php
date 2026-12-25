<x-action-buttons
    :editOnClick="'editEDokumen(' . $eDokumen->id . ')'"
    :deleteUrl="route('e-dokumen.destroy', $eDokumen->id)"
    deleteTable="#table_edokumen" />
