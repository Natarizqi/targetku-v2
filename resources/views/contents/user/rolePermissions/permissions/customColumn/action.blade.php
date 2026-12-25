<x-action-buttons
    :editOnClick="'editPermission(' . $permission->id . ')'"
    :deleteUrl="route('permission.destroy', $permission->id)"
    deleteTable="#table_permission" />
