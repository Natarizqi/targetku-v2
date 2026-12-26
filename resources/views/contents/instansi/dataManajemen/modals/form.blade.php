@php
    $isAdmin = (auth()->user()->user_type ?? '') === 'App\Models\Admin';
@endphp

<x-modal id="modal_manajemen" title="Tambah SDM Manajemen" size="max-w-[640px]">
    <form id="form_manajemen" class="flex flex-col gap-4" novalidate>
        @csrf
        <input type="hidden" id="manajemen_id" value="" />

        @if($isAdmin)
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="instansiId">Instansi</label>
                <select id="instansiId" name="instansiId" class="kt-select" required>
                    <option value="">Pilih Instansi</option>
                    @foreach($instansiManajemen as $inst)
                        <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                    @endforeach
                </select>
                <span class="text-2xs text-muted-foreground">Opsi Jabatan dan Unit Kerja otomatis menyesuaikan instansi terpilih.</span>
            </div>
        @endif

        <div class="grid sm:grid-cols-3 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="gelarDepan">Gelar Depan</label>
                <input type="text" id="gelarDepan" name="gelarDepan" class="kt-input" placeholder="Dr., dr., dll." />
            </div>
            <div class="flex flex-col gap-1.5 sm:col-span-2">
                <label class="kt-form-label text-sm" for="namaLengkap">Nama Lengkap</label>
                <input type="text" id="namaLengkap" name="namaLengkap" class="kt-input" placeholder="Nama lengkap SDM" required />
            </div>
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="gelarBelakang">Gelar Belakang</label>
                <input type="text" id="gelarBelakang" name="gelarBelakang" class="kt-input" placeholder="S.Kom, M.M." />
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="kelamin">Jenis Kelamin</label>
                <select id="kelamin" name="kelamin" class="kt-select" required>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="status_sdm">Status</label>
                <select id="status_sdm" name="status" class="kt-select" required>
                    <option value="Y">Aktif</option>
                    <option value="N">Tidak Aktif</option>
                </select>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="email_sdm">Email</label>
                <input type="email" id="email_sdm" name="email" class="kt-input" placeholder="nama@instansi.id" required />
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="noHp_sdm">No. HP</label>
                <input type="text" id="noHp_sdm" name="noHp" class="kt-input" placeholder="08xxxxxxxxxx" />
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="jabatan_sdm">Jabatan</label>
                <select id="jabatan_sdm" name="jabatan" class="kt-select" required>
                    <option value="">Pilih Jabatan</option>
                </select>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="unitKerja_sdm">Unit Kerja</label>
                <select id="unitKerja_sdm" name="unitKerja" class="kt-select" required>
                    <option value="">Pilih Unit Kerja</option>
                </select>
            </div>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_manajemen" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
    </x-slot:footer>
</x-modal>
