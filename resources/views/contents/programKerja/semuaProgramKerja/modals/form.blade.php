<x-modal id="modal_proker" title="Tambah Program Kerja" size="max-w-[660px]">
    <form id="form_proker" class="flex flex-col gap-4" novalidate>
        @csrf
        <input type="hidden" id="proker_id" value="" />

        @if($isAdmin)
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="proker_instansiId">Instansi</label>
                <select id="proker_instansiId" name="instansiId" class="kt-select" required>
                    <option value="">Pilih Instansi</option>
                    @foreach($instansi as $inst)
                        <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="namaProgramKerja">Nama Program Kerja</label>
            <input type="text" id="namaProgramKerja" name="namaProgramKerja" class="kt-input" placeholder="Contoh: Optimalisasi Layanan Rawat Jalan" required />
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="proker_deskripsi">Deskripsi</label>
            <textarea id="proker_deskripsi" name="deskripsi" rows="3" class="kt-textarea" placeholder="Uraian singkat ruang lingkup program kerja"></textarea>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="mulaiProgramKerja">Tanggal Mulai</label>
                <input type="date" id="mulaiProgramKerja" name="mulaiProgramKerja" class="kt-input tabular-nums" required />
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="batasWaktu">Batas Waktu</label>
                <input type="date" id="batasWaktu" name="batasWaktu" class="kt-input tabular-nums" required />
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="leaderProgramKerja">Leader Program Kerja</label>
                <select id="leaderProgramKerja" name="leaderProgramKerja" class="kt-select" required>
                    <option value="">Pilih Leader</option>
                </select>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="biayaProgramKerja">Anggaran Total (Rp)</label>
                <input type="number" id="biayaProgramKerja" name="biayaProgramKerja" class="kt-input tabular-nums" min="0" value="0" required />
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="statusProgramKerja">Status Program Kerja</label>
                <select id="statusProgramKerja" name="statusProgramKerja" class="kt-select" required>
                    <option value="aktif">Aktif</option>
                    <option value="tidak">Tidak Aktif</option>
                </select>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="statusPengerjaan">Status Pengerjaan</label>
                <select id="statusPengerjaan" name="statusPengerjaan" class="kt-select" required>
                    <option value="berjalan">Berjalan</option>
                    <option value="pending">Pending</option>
                    <option value="selesai">Selesai</option>
                </select>
            </div>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_proker" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
    </x-slot:footer>
</x-modal>
