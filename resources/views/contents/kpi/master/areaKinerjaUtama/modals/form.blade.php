<x-modal id="modal_aku" title="Tambah Area Kinerja Utama" size="max-w-[500px]">
    <form id="form_aku" class="flex flex-col gap-4" novalidate>
        @csrf
        <input type="hidden" id="aku_id" value="" />

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="namaAreaKinerjaUtama">Nama Area Kinerja Utama</label>
            <input type="text" id="namaAreaKinerjaUtama" name="namaAreaKinerjaUtama" class="kt-input" placeholder="Contoh: Pelayanan Publik" required />
        </div>

        @if($isAdmin)
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="aku_instansiId">Instansi</label>
                <select id="aku_instansiId" name="instansiId" class="kt-select">
                    <option value="">Global (Semua Instansi)</option>
                    @foreach($instansi as $inst)
                        <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div class="grid sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="aku_tahun">Tahun</label>
                <select id="aku_tahun" name="tahun" class="kt-select" required>
                    @foreach($tahun as $th)
                        <option value="{{ $th }}" @selected((int) $th === (int) date('Y'))>{{ $th }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="aku_jenisData">Jenis Data</label>
                <select id="aku_jenisData" name="jenisData" class="kt-select">
                    <option value="other">Lokal</option>
                    <option value="main">Global</option>
                </select>
            </div>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_aku" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
    </x-slot:footer>
</x-modal>
