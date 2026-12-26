<x-modal id="modal_instansi_verifikasi" title="Verifikasi Registrasi Instansi" size="max-w-[540px]">
    <form id="form_instansi_verifikasi" class="flex flex-col gap-4" novalidate>
        @csrf
        <input type="hidden" id="verif_instansi_id" value="" />
        <input type="hidden" id="verif_status_reg" name="statusReg" value="Setuju" />

        <div id="verif_instansi_info" class="rounded-lg border border-border bg-muted/20 p-3.5 text-xs flex flex-col gap-1.5"></div>

        <div id="verif_surat_wrap" class="hidden rounded-lg border border-border bg-card px-3.5 py-2.5 items-center justify-between gap-2 text-xs">
            <div class="flex items-center gap-2 min-w-0">
                <i class="ki-filled ki-document text-primary text-base shrink-0"></i>
                <span class="font-medium text-foreground truncate">Surat Pernyataan Instansi</span>
            </div>
            <a id="verif_surat_link" href="#" class="kt-btn kt-btn-outline kt-btn-xs shrink-0">
                <i class="ki-filled ki-file-down text-xs"></i>
                Unduh Surat
            </a>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="verif_kode_instansi">Kode Instansi (Prefix SDM)</label>
            <input type="text" id="verif_kode_instansi" name="kodeInstansi" class="kt-input" placeholder="Contoh: RSUD-01-" required />
            <span class="text-2xs text-muted-foreground">Diperlukan saat menyetujui registrasi sebagai awalan No. Registrasi SDM.</span>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="verif_paket_id">Paket Subscribe Awal</label>
            <select id="verif_paket_id" name="paketId" class="kt-select" required>
                <option value="">Pilih Paket Subscribe</option>
                @foreach($paketSubscribe as $paket)
                    <option value="{{ $paket->id }}">{{ $paket->nama_paket }} ({{ $paket->lama_masa_subscribe }} hari)</option>
                @endforeach
            </select>
            <span class="text-2xs text-muted-foreground">Saat disetujui, akun instansi dan seluruh SDM di bawahnya aktif sesuai durasi paket ini.</span>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" id="btn_verif_tolak" class="kt-btn kt-btn-outline kt-btn-sm text-destructive mr-auto">
            Tolak Registrasi
        </button>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="button" id="btn_verif_setuju" class="kt-btn kt-btn-primary kt-btn-sm">
            <i class="ki-filled ki-check-circle text-sm"></i>
            Setujui &amp; Aktifkan
        </button>
    </x-slot:footer>
</x-modal>
