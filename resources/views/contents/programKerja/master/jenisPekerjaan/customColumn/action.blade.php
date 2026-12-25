<x-action-buttons
    :editOnClick="'editJenisPekerjaan(' . $jenisPekerjaan->id . ')'"
    :deleteUrl="route('jenis-pekerjaan.destroy', $jenisPekerjaan->id)"
    deleteTable="#table_jenis_pekerjaan" />
