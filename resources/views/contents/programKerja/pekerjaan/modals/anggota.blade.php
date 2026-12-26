<x-modal id="modal_anggota_pekerjaan" title="Kelola Anggota Pekerjaan" size="max-w-[640px]">
    <form id="form_anggota_pekerjaan" method="POST" novalidate class="flex flex-col gap-4">
        @csrf
        <div id="anggota_hidden_inputs"></div>

        {{-- Info Pekerjaan --}}
        <div class="rounded-lg border border-border bg-muted/40 p-3 flex items-start justify-between gap-3">
            <div class="flex flex-col gap-0.5 min-w-0">
                <div class="text-[11px] font-medium text-muted-foreground">Pekerjaan</div>
                <div id="anggota_modal_judul" class="text-sm font-semibold text-foreground truncate">-</div>
                <div class="text-xs text-secondary-foreground mt-0.5">
                    Leader: <span id="anggota_modal_leader" class="font-medium text-foreground">-</span>
                </div>
            </div>
            <span id="anggota_modal_count_badge" class="kt-badge kt-badge-sm kt-badge-light kt-badge-primary shrink-0 tabular-nums">
                0 anggota
            </span>
        </div>

        {{-- Baris Tambah Anggota Cepat --}}
        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-xs" for="anggota_picker_select">Tambah Anggota ke Pekerjaan</label>
            <div class="flex items-stretch gap-2">
                <div class="flex-1 min-w-0">
                    <select id="anggota_picker_select"
                            data-tom-create="true"
                            data-placeholder="Pilih anggota instansi atau ketik nama baru..."
                            class="kt-select w-full">
                        <option value="">Pilih anggota instansi atau ketik nama baru...</option>
                    </select>
                </div>
                <button type="button"
                        id="btn_tambah_anggota_row"
                        class="kt-btn kt-btn-outline kt-btn-sm shrink-0">
                    <i class="ki-filled ki-plus text-xs"></i>
                    Tambah
                </button>
            </div>
            <p class="text-[11px] text-muted-foreground">Pilih dari daftar anggota instansi atau ketik nama baru lalu klik Tambah.</p>
        </div>

        {{-- Tabel Daftar Anggota Pekerjaan --}}
        <div class="rounded-lg border border-border overflow-x-auto">
            <table class="kt-table kt-table-border text-xs w-full">
                <thead>
                    <tr>
                        <th class="w-10 text-center">No</th>
                        <th>Nama Anggota</th>
                        <th>Beban Tugas (Proker Ini)</th>
                        <th class="w-16 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="anggota_modal_tbody">
                    <tr>
                        <td colspan="4" class="text-center py-6 text-muted-foreground">Memuat daftar anggota...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_anggota_pekerjaan" class="kt-btn kt-btn-primary kt-btn-sm">Simpan Anggota</button>
    </x-slot:footer>
</x-modal>
