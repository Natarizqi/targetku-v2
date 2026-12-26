<x-modal id="modal_pesan_sistem" title="Tambah Pesan Sistem">
    <form id="form_pesan_sistem" class="flex flex-col gap-4" novalidate>
        <input type="hidden" id="pesan_id" name="id" />
        <input type="hidden" name="kategoriParameter" value="pesan_sistem" />

        <div>
            <label class="kt-form-label" for="pesan_namaParameter">Jenis Pesan <span class="text-destructive">*</span></label>
            <select id="pesan_namaParameter" name="namaParameter" class="kt-select w-full">
                <option value="">Pilih jenis pesan...</option>
                @foreach($namaPesan as $item)
                    <option value="{{ $item['nama_parameter'] }}">{{ $item['judul'] }}</option>
                @endforeach
            </select>
            <p class="text-xs text-destructive mt-1 hidden" data-error="namaParameter"></p>
        </div>

        <div>
            <label class="kt-form-label" for="pesan_isi">Isi Pesan <span class="text-destructive">*</span></label>
            <textarea id="pesan_isi" name="isi" rows="4" class="kt-textarea w-full" placeholder="Tulis pesan sistem..."></textarea>
            <p class="text-xs text-destructive mt-1 hidden" data-error="isi"></p>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_pesan_sistem" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
    </x-slot:footer>
</x-modal>
