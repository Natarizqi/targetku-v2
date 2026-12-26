<x-modal id="modal_pekerjaan" title="Tambah Pekerjaan" size="max-w-[660px]">
    <form id="form_pekerjaan" class="flex flex-col gap-4" novalidate>
        @csrf
        <input type="hidden" id="pekerjaan_id" value="" />

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="namaPekerjaan">Nama Pekerjaan</label>
            <input type="text" id="namaPekerjaan" name="namaPekerjaan" class="kt-input" placeholder="Judul pekerjaan" required />
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="leaderPekerjaan">Penanggung Jawab (Leader)</label>
                <select id="leaderPekerjaan" name="leaderPekerjaan" class="kt-select" required>
                    <option value="">Pilih Leader</option>
                </select>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="kpiPekerjaan">KPI Terkait (opsional)</label>
                <select id="kpiPekerjaan" name="kpiPekerjaan" class="kt-select">
                    <option value="">Tidak dihubungkan</option>
                    @foreach($listKpi as $k)
                        <option value="{{ $k->id }}">{{ $k->namaKpi ? $k->namaKpi->nama : $k->nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="prioritasPekerjaan">Prioritas</label>
                <select id="prioritasPekerjaan" name="prioritasPekerjaan" class="kt-select" required>
                    @foreach($prioritas as $pr)
                        <option value="{{ $pr->id }}">{{ $pr->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="pekerjaan_batasWaktu">Batas Waktu</label>
                <input type="date" id="pekerjaan_batasWaktu" name="batasWaktu" class="kt-input tabular-nums" required />
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="anggaranBiayaPekerjaan">Anggaran (Rp)</label>
                <input type="number" id="anggaranBiayaPekerjaan" name="anggaranBiayaPekerjaan" class="kt-input tabular-nums" min="0" value="0" required />
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="pekerjaan_status">Status Pekerjaan</label>
            <select id="pekerjaan_status" name="statusPekerjaan" class="kt-select" required>
                <option value="list">Daftar Tunggu</option>
                <option value="open">Pekerjaan Bisa Dimulai</option>
                <option value="on progress">Sedang Dikerjakan</option>
                <option value="done">Selesai</option>
                <option value="hold">Ditunda</option>
            </select>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="pekerjaan_catatan">Catatan / Deskripsi</label>
            <textarea id="pekerjaan_catatan" name="catatan" rows="3" class="kt-textarea" placeholder="Detail pekerjaan"></textarea>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_pekerjaan" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
    </x-slot:footer>
</x-modal>
