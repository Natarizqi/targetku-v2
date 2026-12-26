<div class="kt-card overflow-hidden">
    <div class="px-5 py-4 border-b border-border flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <span class="size-7 rounded-lg bg-primary text-primary-foreground text-xs font-semibold inline-flex items-center justify-center shrink-0">2</span>
            <div>
                <h3 class="text-sm font-semibold text-foreground">Program Kerja &amp; Total Anggaran</h3>
                <p class="text-xs text-muted-foreground">Buat Program Kerja baru beserta pagu anggarannya, atau tambahkan pekerjaan ke Program Kerja yang sudah berjalan.</p>
            </div>
        </div>

        <div class="inline-flex items-center p-1 rounded-lg bg-muted/60 border border-border" role="tablist" aria-label="Mode Program Kerja">
            <button type="button" data-rt-proker-mode="new"
                    class="px-3 py-1.5 rounded-md text-xs font-medium transition-colors bg-card text-foreground shadow-xs">
                Buat Proker Baru
            </button>
            <button type="button" data-rt-proker-mode="existing"
                    class="px-3 py-1.5 rounded-md text-xs font-medium transition-colors text-secondary-foreground hover:text-foreground">
                Pakai Proker Eksisting
            </button>
        </div>
    </div>

    <div class="p-5">
        {{-- Mode: Buat Program Kerja Baru --}}
        <div id="rt_proker_panel_new" class="flex flex-col gap-4">
            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="rt_nama_proker">Nama Program Kerja <span class="text-destructive">*</span></label>
                    <input type="text" id="rt_nama_proker" name="namaProgramKerja" class="kt-input" placeholder="Contoh: Digitalisasi Layanan Administrasi Terpadu" />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="rt_leader_proker">Leader Program Kerja <span class="text-destructive">*</span></label>
                    <select id="rt_leader_proker" name="leaderProgramKerja" class="kt-select">
                        <option value="">Pilih Leader</option>
                    </select>
                </div>
            </div>

            <div class="grid sm:grid-cols-4 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="rt_mulai_proker">Tanggal Mulai <span class="text-destructive">*</span></label>
                    <input type="date" id="rt_mulai_proker" name="mulaiProgramKerja" class="kt-input tabular-nums" value="{{ $defaultTahun }}-01-01" />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="rt_batas_proker">Batas Waktu <span class="text-destructive">*</span></label>
                    <input type="date" id="rt_batas_proker" name="batasWaktu" class="kt-input tabular-nums" value="{{ $defaultTahun }}-12-31" />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="rt_status_proker">Status Program Kerja</label>
                    <select id="rt_status_proker" name="statusProgramKerja" class="kt-select">
                        <option value="aktif">Aktif</option>
                        <option value="tidak">Tidak Aktif</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="rt_status_pengerjaan">Status Pengerjaan</label>
                    <select id="rt_status_pengerjaan" name="statusPengerjaan" class="kt-select">
                        <option value="berjalan">Berjalan</option>
                        <option value="pending">Pending</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4 items-start">
                <div class="flex flex-col gap-1.5">
                    <div class="flex items-center justify-between gap-2">
                        <label class="kt-form-label text-sm" for="rt_biaya_proker">Total Anggaran Program Kerja (Rp)</label>
                        <label class="inline-flex items-center gap-1.5 text-xs text-secondary-foreground cursor-pointer select-none">
                            <input type="checkbox" id="rt_auto_anggaran" name="autoAnggaranProker" value="1" checked class="kt-checkbox kt-checkbox-sm" />
                            <span>Hitung otomatis dari pekerjaan</span>
                        </label>
                    </div>
                    <input type="number" id="rt_biaya_proker" name="biayaProgramKerja" class="kt-input tabular-nums" min="0" value="0" readonly />
                    <p id="rt_biaya_proker_hint" class="text-[11px] text-muted-foreground">
                        Pagu Program Kerja akan otomatis menyesuaikan total anggaran seluruh baris pekerjaan di Blok 3.
                    </p>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="rt_deskripsi_proker">Deskripsi (Opsional)</label>
                    <textarea id="rt_deskripsi_proker" name="deskripsi" rows="2" class="kt-textarea" placeholder="Uraian singkat ruang lingkup program kerja"></textarea>
                </div>
            </div>
        </div>

        {{-- Mode: Pakai Program Kerja Eksisting --}}
        <div id="rt_proker_panel_existing" class="hidden flex flex-col gap-3">
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="rt_existing_proker_id">Pilih Program Kerja Eksisting <span class="text-destructive">*</span></label>
                <select id="rt_existing_proker_id" name="existingProkerId" class="kt-select">
                    <option value="">Pilih Program Kerja...</option>
                </select>
            </div>
            <div id="rt_existing_proker_preview" class="hidden rounded-lg border border-border bg-muted/40 p-3 text-xs flex flex-wrap items-center gap-x-5 gap-y-1.5"></div>
        </div>
    </div>
</div>
