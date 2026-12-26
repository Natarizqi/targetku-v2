<x-modal id="modal_anggota_pekerjaan" title="Kelola Anggota Pekerjaan" size="max-w-[540px]">
    <form id="form_anggota_pekerjaan" method="POST" novalidate class="flex flex-col gap-4">
        @csrf
        <div class="rounded-lg border border-border bg-muted/40 p-3 flex flex-col gap-1">
            <div class="text-xs text-muted-foreground">Pekerjaan</div>
            <div id="anggota_modal_judul" class="text-sm font-medium text-foreground">-</div>
            <div class="text-xs text-secondary-foreground mt-0.5">
                Leader: <span id="anggota_modal_leader" class="font-medium text-foreground">-</span>
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="anggota_pekerjaan_select">Daftar Anggota Tim</label>
            <select id="anggota_pekerjaan_select"
                    name="anggotaPekerjaan[]"
                    multiple
                    data-tom-create="true"
                    data-placeholder="Cari atau ketik nama anggota..."
                    class="kt-select w-full">
            </select>
            <p class="text-xs text-muted-foreground">Pilih anggota yang sudah ada di instansi atau ketik nama baru lalu tekan Enter.</p>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_anggota_pekerjaan" class="kt-btn kt-btn-primary kt-btn-sm">Simpan Anggota</button>
    </x-slot:footer>
</x-modal>
