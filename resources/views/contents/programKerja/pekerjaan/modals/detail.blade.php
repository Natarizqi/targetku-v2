<x-modal id="modal_detail_pekerjaan" title="Detail Pekerjaan" size="max-w-[680px]">
    <div id="detail_pekerjaan_loading" class="py-10 text-center text-sm text-muted-foreground">
        Memuat detail pekerjaan...
    </div>

    <div id="detail_pekerjaan_content" class="hidden flex flex-col gap-5">
        {{-- Judul & Badges --}}
        <div class="flex flex-col gap-2">
            <div id="detail_pekerjaan_badges" class="flex flex-wrap items-center gap-1.5"></div>
            <h4 id="detail_pekerjaan_judul" class="text-base font-semibold text-foreground leading-snug">-</h4>
            <p id="detail_pekerjaan_catatan" class="text-sm text-secondary-foreground whitespace-pre-line hidden"></p>
        </div>

        {{-- Ringkasan Metadata --}}
        <div class="grid sm:grid-cols-2 gap-3">
            <div class="rounded-lg border border-border bg-muted/30 p-3 flex flex-col gap-1">
                <span class="text-[11px] font-medium text-muted-foreground">KPI Terkait</span>
                <div id="detail_pekerjaan_kpi" class="text-sm text-foreground">-</div>
            </div>

            <div class="rounded-lg border border-border bg-muted/30 p-3 flex flex-col gap-1">
                <span class="text-[11px] font-medium text-muted-foreground">Batas Waktu</span>
                <div id="detail_pekerjaan_batas_waktu" class="text-sm font-medium text-foreground tabular-nums">-</div>
            </div>

            <div class="rounded-lg border border-border bg-muted/30 p-3 flex flex-col gap-1">
                <span class="text-[11px] font-medium text-muted-foreground">Penanggung Jawab (Leader)</span>
                <div id="detail_pekerjaan_leader" class="text-sm font-medium text-foreground">-</div>
            </div>

            <div class="rounded-lg border border-border bg-muted/30 p-3 flex flex-col gap-1.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[11px] font-medium text-muted-foreground">Realisasi vs Pagu Anggaran</span>
                    <button type="button" id="detail_btn_biaya" class="text-[11px] font-medium text-primary hover:underline">
                        Input Biaya
                    </button>
                </div>
                <div class="flex items-baseline justify-between gap-2 tabular-nums">
                    <span id="detail_pekerjaan_biaya" class="text-sm font-semibold text-foreground">Rp 0,00</span>
                    <span id="detail_pekerjaan_anggaran" class="text-xs text-muted-foreground">Pagu: Rp 0,00</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="flex-1 h-1.5 rounded-full bg-muted overflow-hidden">
                        <div id="detail_pekerjaan_biaya_bar" class="h-full bg-primary rounded-full transition-all" style="width: 0%"></div>
                    </div>
                    <span id="detail_pekerjaan_biaya_pct" class="text-[11px] font-medium text-secondary-foreground tabular-nums">0%</span>
                </div>
            </div>
        </div>

        {{-- Anggota Tim --}}
        <div class="flex flex-col gap-2">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-foreground">Anggota Tim</span>
                <button type="button" id="detail_btn_anggota" class="kt-btn kt-btn-outline kt-btn-xs">
                    <i class="ki-filled ki-users text-xs"></i>
                    Kelola Anggota
                </button>
            </div>
            <div class="rounded-lg border border-border overflow-x-auto">
                <table class="kt-table kt-table-border text-xs w-full">
                    <thead>
                        <tr>
                            <th class="w-10 text-center">No</th>
                            <th>Nama Anggota</th>
                            <th>Beban Tugas (Proker Ini)</th>
                        </tr>
                    </thead>
                    <tbody id="detail_pekerjaan_anggota_tbody">
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted-foreground">-</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Dokumen Pendukung --}}
        <div class="flex flex-col gap-2">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-foreground">Dokumen Pendukung</span>
                <button type="button" id="detail_btn_dokumen" class="kt-btn kt-btn-outline kt-btn-xs">
                    <i class="ki-filled ki-document text-xs"></i>
                    Kelola Dokumen
                </button>
            </div>
            <div id="detail_pekerjaan_dokumen" class="flex flex-col gap-1.5"></div>
        </div>
    </div>

    <x-slot:footer>
        <div class="flex flex-wrap items-center justify-between gap-2 w-full">
            <div class="flex items-center gap-2">
                <a id="detail_btn_forum" href="#" class="kt-btn kt-btn-outline kt-btn-sm hidden">
                    <i class="ki-filled ki-messages text-sm"></i>
                    Diskusi Forum
                </a>
                <button type="button" id="detail_btn_edit" class="kt-btn kt-btn-outline kt-btn-sm">
                    <i class="ki-filled ki-notepad-edit text-sm"></i>
                    Ubah
                </button>
            </div>
            <button type="button" class="kt-btn kt-btn-primary kt-btn-sm" data-kt-modal-dismiss="true">Tutup</button>
        </div>
    </x-slot:footer>
</x-modal>
