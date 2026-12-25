<x-action-buttons
    :editOnClick="'editRole(' . $role->id . ')'"
    :deleteUrl="route('role.destroy', $role->id)"
    deleteTable="#table_role" />
