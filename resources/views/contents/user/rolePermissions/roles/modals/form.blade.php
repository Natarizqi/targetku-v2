<x-modal id="modal_role" title="Tambah Role" size="max-w-[500px]">
    <form id="form_role" class="flex flex-col gap-4">
        @csrf
        <input type="hidden" id="role_id" value="" />

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="namaRole">Nama Role</label>
            <input type="text" id="namaRole" name="namaRole" class="kt-input" placeholder="Contoh: Admin Instansi" required />
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="ubahDataUserLain">Ubah Data User Lain</label>
                <select id="ubahDataUserLain" name="ubahDataUserLain" class="kt-select" required>
                    <option value="tidak">Tidak</option>
                    <option value="ya">Ya</option>
                </select>
                <span class="text-2xs text-secondary-foreground">Izinkan mengedit data milik user lain.</span>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="lihatDataUserLain">Lihat Data User Lain</label>
                <select id="lihatDataUserLain" name="lihatDataUserLain" class="kt-select" required>
                    <option value="tidak">Tidak</option>
                    <option value="ya">Ya</option>
                </select>
                <span class="text-2xs text-secondary-foreground">Izinkan melihat data milik user lain.</span>
            </div>
        </div>

        <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
            <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
        </div>
    </form>
</x-modal>
