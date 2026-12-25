<x-modal id="modal_role_permission" title="Atur Permission Role" size="max-w-[860px]">
    <form id="form_role_permission" class="flex flex-col gap-4">
        @csrf
        <input type="hidden" id="perm_role_id" value="" />

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-border">
            <div class="kt-input kt-input-sm grow max-w-sm">
                <i class="ki-filled ki-magnifier text-muted-foreground"></i>
                <input type="text"
                       id="search_role_permission"
                       placeholder="Cari grup atau nama permission..." />
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span id="role_permission_counter" class="kt-badge kt-badge-sm kt-badge-light kt-badge-primary">0 / 0 dipilih</span>
                <button type="button" class="kt-btn kt-btn-outline kt-btn-xs" onclick="toggleVisibleRolePermissions(true)">Pilih Semua</button>
                <button type="button" class="kt-btn kt-btn-outline kt-btn-xs" onclick="toggleVisibleRolePermissions(false)">Kosongkan</button>
            </div>
        </div>

        <div id="role_permission_empty_search" class="hidden text-center py-6 text-xs text-muted-foreground">
            Tidak ada permission yang cocok dengan kata kunci pencarian.
        </div>

        @livewire('user.list-permission-role')

        <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
            <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan Permission</button>
        </div>
    </form>
</x-modal>
