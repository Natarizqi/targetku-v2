<x-modal id="modal_user_password" title="Ganti Password User" size="max-w-[440px]">
    <form id="form_user_password" class="flex flex-col gap-4">
        @csrf
        <input type="hidden" id="pw_user_id" value="" />

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="pw_password">Password Baru</label>
            <div class="kt-input" data-kt-toggle-password="true">
                <input type="password" id="pw_password" name="password" placeholder="Minimal 8 karakter" required />
                <button type="button" class="kt-btn kt-btn-sm kt-btn-ghost kt-btn-icon bg-transparent! -me-1.5" data-kt-toggle-password-trigger="true">
                    <span class="kt-toggle-password-active:hidden"><i class="ki-filled ki-eye text-muted-foreground"></i></span>
                    <span class="hidden kt-toggle-password-active:block"><i class="ki-filled ki-eye-slash text-muted-foreground"></i></span>
                </button>
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="pw_password_confirmation">Konfirmasi Password Baru</label>
            <div class="kt-input" data-kt-toggle-password="true">
                <input type="password" id="pw_password_confirmation" name="password_confirmation" placeholder="Ulangi password baru" required />
                <button type="button" class="kt-btn kt-btn-sm kt-btn-ghost kt-btn-icon bg-transparent! -me-1.5" data-kt-toggle-password-trigger="true">
                    <span class="kt-toggle-password-active:hidden"><i class="ki-filled ki-eye text-muted-foreground"></i></span>
                    <span class="hidden kt-toggle-password-active:block"><i class="ki-filled ki-eye-slash text-muted-foreground"></i></span>
                </button>
            </div>
        </div>

        <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
            <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Perbarui Password</button>
        </div>
    </form>
</x-modal>
