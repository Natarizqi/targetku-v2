@php
    $isAdmin = (auth()->user()->user_type ?? '') === 'App\Models\Admin';
@endphp

<x-modal id="modal_karyawan" title="Tambah Karyawan / Anggota" size="max-w-[560px]">
    <form id="form_karyawan" class="flex flex-col gap-4" novalidate>
        @csrf
        <input type="hidden" id="karyawan_id" value="" />

        @if($isAdmin)
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="karyawan_instansiId">Instansi</label>
                <select id="karyawan_instansiId" name="instansiId" class="kt-select" required>
                    <option value="">Pilih Instansi</option>
                    @foreach($instansi as $inst)
                        <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                    @endforeach
                </select>
                <span class="text-2xs text-muted-foreground">Opsi Jabatan dan Unit Kerja otomatis menyesuaikan instansi terpilih.</span>
            </div>
        @endif

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="namaAnggota">Nama Karyawan / Anggota</label>
            <input type="text" id="namaAnggota" name="namaAnggota" class="kt-input" placeholder="Contoh: Budi Santoso" required />
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="karyawan_jabatanId">Jabatan <span class="text-muted-foreground font-normal">(opsional)</span></label>
                <select id="karyawan_jabatanId" name="jabatanId" class="kt-select">
                    <option value="">Pilih Jabatan</option>
                </select>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="karyawan_unitKerjaId">Unit Kerja <span class="text-muted-foreground font-normal">(opsional)</span></label>
                <select id="karyawan_unitKerjaId" name="unitKerjaId" class="kt-select">
                    <option value="">Pilih Unit Kerja</option>
                </select>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="karyawan_noHp">No. HP <span class="text-muted-foreground font-normal">(opsional)</span></label>
                <input type="text" id="karyawan_noHp" name="noHp" class="kt-input tabular-nums" placeholder="08xxxxxxxxxx" />
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="karyawan_statusData">Status</label>
                <select id="karyawan_statusData" name="statusData" class="kt-select" required>
                    <option value="Y">Aktif</option>
                    <option value="T">Tidak Aktif</option>
                </select>
            </div>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_karyawan" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
    </x-slot:footer>
</x-modal>
