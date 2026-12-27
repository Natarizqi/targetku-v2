<x-modal id="modal_instansi_akun" title="Akun Login Instansi" size="max-w-[480px]">
    <form id="form_instansi_akun" class="flex flex-col gap-4" novalidate>
        @csrf
        <input type="hidden" id="akun_instansi_id" value="" />

        <div class="rounded-lg border border-border bg-muted/30 p-3.5 text-xs flex flex-col gap-1.5" id="akun_instansi_info"></div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="akun_username">No. Register / Username Login</label>
            <input type="text" id="akun_username" name="username" class="kt-input" placeholder="Sesuai Kode Instansi (mis. RSUD-HB-01)" required />
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="akun_password">Password Baru (opsional)</label>
            <input type="password" id="akun_password" name="password" class="kt-input" placeholder="Kosongkan jika tidak ingin mengubah password" />
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_instansi_akun" class="kt-btn kt-btn-primary kt-btn-sm">Simpan Akun</button>
    </x-slot:footer>
</x-modal>
