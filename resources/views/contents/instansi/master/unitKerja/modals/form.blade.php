@php
    $isAdmin = (auth()->user()->user_type ?? '') === 'App\Models\Admin';
@endphp

<x-modal id="modal_unit_kerja" title="Tambah Unit Kerja" size="max-w-[480px]">
    <form id="form_unit_kerja" class="flex flex-col gap-4" novalidate>
        @csrf
        <input type="hidden" id="unit_kerja_id" value="" />

        @if($isAdmin)
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="unit_instansiId">Instansi</label>
                <select id="unit_instansiId" name="instansiId" class="kt-select" required>
                    <option value="">Pilih Instansi</option>
                    @foreach($instansi as $inst)
                        <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="namaUnitKerja">Nama Unit Kerja</label>
            <input type="text" id="namaUnitKerja" name="namaUnitKerja" class="kt-input" placeholder="Contoh: Bidang Perencanaan" required />
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="unit_statusData">Status</label>
            <select id="unit_statusData" name="statusData" class="kt-select" required>
                <option value="Y">Aktif</option>
                <option value="T">Tidak Aktif</option>
            </select>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_unit_kerja" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
    </x-slot:footer>
</x-modal>
