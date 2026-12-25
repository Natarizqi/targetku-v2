<x-action-buttons
    :editOnClick="'editForum(' . $forum->id . ')'"
    :deleteUrl="route('forum.destroy', $forum->id)"
    deleteTable="#table_forum" />
