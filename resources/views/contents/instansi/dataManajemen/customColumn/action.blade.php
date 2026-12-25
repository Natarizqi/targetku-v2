<x-action-buttons
    :editOnClick="'editManajemen(' . $manajemen->id . ')'"
    :deleteUrl="route('data-manajemen.destroy', $manajemen->id)"
    deleteTable="#table_manajemen">
    <button type="button"
            onclick="previewManajemen({{ $manajemen->id }})"
            class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost"
            title="Detail SDM">
        <i class="ki-filled ki-eye text-sm"></i>
    </button>
    <button type="button"
            onclick="resetAkunManajemen({{ $manajemen->id }})"
            class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost"
            title="Reset Akun">
        <i class="ki-filled ki-arrows-circle text-sm"></i>
    </button>
</x-action-buttons>
