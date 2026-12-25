<x-modal id="modal_permission" title="Tambah Permission" size="max-w-[480px]">
    <form id="form_permission" class="flex flex-col gap-4">
        @csrf
        <input type="hidden" id="permission_id" value="" />

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="namaPermission">Nama Permission</label>
            <input type="text" id="namaPermission" name="namaPermission" class="kt-input" placeholder="Contoh: kpi-lihat" required />
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="grupPermission">Grup Permission</label>
            <select id="grupPermission" name="grupPermission" class="kt-select" required>
                <option value="">Pilih Grup Permission</option>
                @foreach($grupPermission as $grup)
                    <option value="{{ $grup->id }}">{{ $grup->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
            <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
        </div>
    </form>
</x-modal>
