<x-action-buttons
    :editOnClick="'editPrioritas(' . $prioritasPekerjaan->id . ')'"
    :deleteUrl="route('prioritas-pekerjaan.destroy', $prioritasPekerjaan->id)"
    deleteTable="#table_prioritas" />
