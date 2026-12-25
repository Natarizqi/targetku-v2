<x-modal id="modal_user_role" title="Atur Role User" size="max-w-[440px]">
    <form id="form_user_role" class="flex flex-col gap-4">
        @csrf
        <input type="hidden" id="role_user_id" value="" />

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="user_role_select">Pilih Role</label>
            <select id="user_role_select" name="role[]" class="kt-select" multiple required>
                @foreach($role as $item)
                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                @endforeach
            </select>
            <span class="text-2xs text-secondary-foreground">Ketik untuk mencari &amp; memilih satu atau beberapa role. Klik tanda × untuk menghapus role.</span>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_user_role" class="kt-btn kt-btn-primary kt-btn-sm">Simpan Role</button>
    </x-slot:footer>
</x-modal>
