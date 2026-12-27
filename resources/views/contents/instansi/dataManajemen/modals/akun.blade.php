<x-modal id="modal_manajemen_akun" title="Akun Login SDM Manajemen" size="max-w-[480px]">
    <form id="form_manajemen_akun" class="flex flex-col gap-4" novalidate>
        @csrf
        <input type="hidden" id="akun_manajemen_id" value="" />
        <input type="hidden" id="akun_manajemen_nama" value="" />

        <div class="rounded-lg border border-border bg-muted/30 p-3.5 text-xs flex flex-col gap-1.5" id="akun_manajemen_info"></div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="akun_manajemen_username">No. Register / Username Login</label>
            <input type="text" id="akun_manajemen_username" name="username" class="kt-input" placeholder="Sesuai No. Register SDM (mis. SDM-2026-001)" required />
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="akun_manajemen_password">Password Baru (opsional)</label>
            <input type="password" id="akun_manajemen_password" name="password" class="kt-input" placeholder="Kosongkan jika tidak ingin mengubah password" />
        </div>
    </form>

    <x-slot:footer>
        <button type="button" id="btn_akun_manajemen_reset" class="kt-btn kt-btn-outline kt-btn-sm mr-auto">
            <i class="ki-filled ki-arrows-circle text-xs"></i>
            Reset Default
        </button>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_manajemen_akun" class="kt-btn kt-btn-primary kt-btn-sm">Simpan Akun</button>
    </x-slot:footer>
</x-modal>
