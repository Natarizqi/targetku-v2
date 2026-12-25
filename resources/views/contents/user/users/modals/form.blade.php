<x-modal id="modal_user" title="Tambah User" size="max-w-[560px]">
    <form id="form_user" class="flex flex-col gap-4">
        @csrf
        <input type="hidden" id="user_id" value="" />

        <div class="grid sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="username">Username</label>
                <input type="text" id="username" name="username" class="kt-input" placeholder="Username login" required />
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="namaUser">Nama Lengkap</label>
                <input type="text" id="namaUser" name="namaUser" class="kt-input" placeholder="Nama lengkap" required />
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="email">Email</label>
                <input type="email" id="email" name="email" class="kt-input" placeholder="nama@email.com" required />
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="noHp">No. HP</label>
                <input type="text" id="noHp" name="noHp" class="kt-input" placeholder="08xxxxxxxxxx" />
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="statusUser">Status Akun</label>
            <select id="statusUser" name="statusUser" class="kt-select" required>
                <option value="aktif">Aktif</option>
                <option value="tidak">Tidak Aktif</option>
            </select>
        </div>

        <div id="user_create_role_field" class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="create_user_role">Role Awal (Opsional)</label>
            <select id="create_user_role" name="role[]" class="kt-select" multiple>
                @foreach($role as $item)
                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                @endforeach
            </select>
            <span class="text-2xs text-secondary-foreground">Ketik untuk mencari &amp; memilih satu atau beberapa role langsung saat pembuatan akun.</span>
        </div>

        <div id="user_password_fields" class="grid sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="password">Password</label>
                <div class="kt-input" data-kt-toggle-password="true">
                    <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" />
                    <button type="button" class="kt-btn kt-btn-sm kt-btn-ghost kt-btn-icon bg-transparent! -me-1.5" data-kt-toggle-password-trigger="true">
                        <span class="kt-toggle-password-active:hidden"><i class="ki-filled ki-eye text-muted-foreground"></i></span>
                        <span class="hidden kt-toggle-password-active:block"><i class="ki-filled ki-eye-slash text-muted-foreground"></i></span>
                    </button>
                </div>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="password_confirmation">Konfirmasi Password</label>
                <div class="kt-input" data-kt-toggle-password="true">
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" />
                    <button type="button" class="kt-btn kt-btn-sm kt-btn-ghost kt-btn-icon bg-transparent! -me-1.5" data-kt-toggle-password-trigger="true">
                        <span class="kt-toggle-password-active:hidden"><i class="ki-filled ki-eye text-muted-foreground"></i></span>
                        <span class="hidden kt-toggle-password-active:block"><i class="ki-filled ki-eye-slash text-muted-foreground"></i></span>
                    </button>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
            <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
        </div>
    </form>
</x-modal>
