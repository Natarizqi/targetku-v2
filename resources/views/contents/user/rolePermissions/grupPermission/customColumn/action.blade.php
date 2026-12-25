<x-action-buttons
    :editOnClick="'editGrupPermission(' . $grupPermission->id . ')'"
    :deleteUrl="route('grup-permission.destroy', $grupPermission->id)"
    deleteTable="#table_grup_permission" />
