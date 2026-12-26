<x-modal id="modal_prioritas" title="Tambah Prioritas Pekerjaan" size="max-w-[460px]">
    <form id="form_prioritas" class="flex flex-col gap-4" novalidate>
        @csrf
        <input type="hidden" id="prioritas_id" value="" />
        @if($isAdmin)
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="prioritas_instansiId">Instansi</label>
                <select id="prioritas_instansiId" name="instansiId" class="kt-select" required>
                    <option value="">Pilih Instansi</option>
                    @foreach($instansi as $inst)
                        <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="namaPrioritasPekerjaan">Nama Prioritas</label>
            <input type="text" id="namaPrioritasPekerjaan" name="namaPrioritasPekerjaan" class="kt-input" placeholder="Contoh: Tinggi" required />
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_prioritas" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
    </x-slot:footer>
</x-modal>
