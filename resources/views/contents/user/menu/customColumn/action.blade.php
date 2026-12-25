<x-action-buttons
    :editOnClick="'editMenu(' . $menu->id . ')'"
    :deleteUrl="route('menu.destroy', $menu->id)"
    deleteTable="#table_menu" />
