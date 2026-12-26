@php
    $isAdmin = (auth()->user()->user_type ?? '') === 'App\Models\Admin';
@endphp

<x-modal id="modal_jabatan" title="Tambah Jabatan" size="max-w-[480px]">
    <form id="form_jabatan" class="flex flex-col gap-4" novalidate>
        @csrf
        <input type="hidden" id="jabatan_id" value="" />

        @if($isAdmin)
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="jabatan_instansiId">Instansi</label>
                <select id="jabatan_instansiId" name="instansiId" class="kt-select" required>
                    <option value="">Pilih Instansi</option>
                    @foreach($instansi as $inst)
                        <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="namaJabatan">Nama Jabatan</label>
            <input type="text" id="namaJabatan" name="namaJabatan" class="kt-input" placeholder="Contoh: Kepala Bagian" required />
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="jabatan_statusData">Status</label>
            <select id="jabatan_statusData" name="statusData" class="kt-select" required>
                <option value="Y">Aktif</option>
                <option value="T">Tidak Aktif</option>
            </select>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_jabatan" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
    </x-slot:footer>
</x-modal>
