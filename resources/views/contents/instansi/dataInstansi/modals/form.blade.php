<x-modal id="modal_instansi" title="Tambah Instansi" size="max-w-[620px]">
    <form id="form_instansi" class="flex flex-col gap-4" novalidate>
        @csrf
        <input type="hidden" id="instansi_id" value="" />

        <div class="grid sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="namaInstansi">Nama Instansi</label>
                <input type="text" id="namaInstansi" name="namaInstansi" class="kt-input" placeholder="Nama instansi" required />
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="kodeInstansi">Kode Instansi</label>
                <input type="text" id="kodeInstansi" name="kodeInstansi" class="kt-input" placeholder="Contoh: RSUD-01-" required />
                <span class="text-2xs text-muted-foreground">Digunakan sebagai prefix No. Registrasi SDM instansi.</span>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="email">Email</label>
                <input type="email" id="email" name="email" class="kt-input" placeholder="admin@instansi.id" required />
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="telepon">Telepon</label>
                <input type="text" id="telepon" name="telepon" class="kt-input" placeholder="021-xxxxxxx / 08xxxxxxxxxx" />
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="2" class="kt-textarea" placeholder="Alamat lengkap instansi"></textarea>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="status">Status Aktif</label>
                <select id="status" name="status" class="kt-select" required>
                    @foreach($status as $st)
                        <option value="{{ $st['kode'] }}">{{ $st['ket'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col gap-1.5" id="instansi_status_reg_wrap">
                <label class="kt-form-label text-sm" for="statusReg">Status Registrasi</label>
                <select id="statusReg" name="statusReg" class="kt-select">
                    @foreach($statusReg as $sr)
                        <option value="{{ $sr['value'] }}">{{ $sr['text'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div id="instansi_akun_fields" class="flex flex-col gap-4 pt-3 border-t border-border">
            <div class="text-xs font-medium text-secondary-foreground">Akun Login Administrator Instansi</div>
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="instansi_username">Username Login</label>
                <input type="text" id="instansi_username" name="username" class="kt-input" placeholder="Tanpa spasi, mis. rsud_harapan" />
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="instansi_password">Password</label>
                    <input type="password" id="instansi_password" name="password" class="kt-input" placeholder="Minimal 8 karakter" />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="instansi_password_confirmation">Konfirmasi Password</label>
                    <input type="password" id="instansi_password_confirmation" name="password_confirmation" class="kt-input" placeholder="Ulangi password" />
                </div>
            </div>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_instansi" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
    </x-slot:footer>
</x-modal>
