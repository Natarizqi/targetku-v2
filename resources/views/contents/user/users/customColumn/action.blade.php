@php
    $roleIds = $user->roles->pluck('id')->values()->all();
    $isSelf = (int) auth()->id() === (int) $user->id;
@endphp
<x-action-buttons
    :editOnClick="'editUser(' . $user->id . ')'"
    :deleteUrl="$isSelf ? null : route('user.destroy', $user->id)"
    deleteTable="#table_users">
    <button type="button"
            onclick="openUserRoleModal({{ $user->id }}, {{ json_encode($roleIds) }})"
            class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost"
            title="Atur Role">
        <i class="ki-filled ki-shield-tick text-sm"></i>
    </button>
    <button type="button"
            onclick="openUserPasswordModal({{ $user->id }})"
            class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost"
            title="Ganti Password">
        <i class="ki-filled ki-key text-sm"></i>
    </button>
</x-action-buttons>
