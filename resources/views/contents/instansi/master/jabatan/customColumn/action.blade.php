<x-action-buttons
    :editOnClick="'editJabatan(' . $jabatan->id . ')'"
    :deleteUrl="route('data-pegawai.jabatan.destroy', $jabatan->id)"
    deleteTable="#table_jabatan" />
