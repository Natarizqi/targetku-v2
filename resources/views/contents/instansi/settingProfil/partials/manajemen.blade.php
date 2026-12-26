@php
    $fotoBase64 = $profile->foto_base64;
    $words = preg_split('/\s+/', trim((string) $profile->nama_lengkap));
    $initials = strtoupper(substr($words[0] ?? 'S', 0, 1) . substr($words[1] ?? '', 0, 1));
@endphp

<div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
    <div class="lg:col-span-4">
        <x-card title="Foto &amp; Konteks SDM" subtitle="Foto profil dan informasi penugasan Anda">
            <div class="flex flex-col items-center gap-4 py-2">
                <div class="size-24 rounded-full border border-border bg-accent flex items-center justify-center overflow-hidden">
                    <img id="profil_avatar_img"
                         src="{{ $fotoBase64 ? 'data:image/png;base64,' . $fotoBase64 : '' }}"
                         alt="Foto Profil"
                         class="w-full h-full object-cover {{ $fotoBase64 ? '' : 'hidden' }}" />
                    <span id="profil_avatar_fallback" class="text-xl font-semibold text-primary {{ $fotoBase64 ? 'hidden' : '' }}">{{ $initials }}</span>
                </div>
                <div class="flex flex-col items-center gap-2 w-full">
                    <input type="file" id="upload_foto_profil" class="kt-input pt-2 w-full text-xs" accept="image/*" />
                    <button type="button" id="btn_hapus_foto_profil" class="kt-btn kt-btn-outline kt-btn-xs text-destructive {{ empty($profile->foto) ? 'hidden' : '' }}">
                        Hapus Foto
                    </button>
                </div>
            </div>

            <div class="mt-4 pt-4 border-t border-border flex flex-col gap-2 text-xs">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-muted-foreground">No. Registrasi</span>
                    <span class="font-medium text-foreground tabular-nums">{{ $profile->noreg }}</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-muted-foreground">Instansi</span>
                    <span class="font-medium text-foreground text-right">{{ $profile->instansiManajemen?->nama_instansi ?? '-' }}</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-muted-foreground">Jabatan</span>
                    <span class="font-medium text-foreground text-right">{{ $profile->jabatan_display }}</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-muted-foreground">Unit Kerja</span>
                    <span class="font-medium text-foreground text-right">{{ $profile->unitKerja?->nama ?? '-' }}</span>
                </div>
            </div>
        </x-card>
    </div>

    <div class="lg:col-span-8">
        <x-card title="Profil Manajemen SDM" subtitle="Perbarui data pribadi dan nomor kontak Anda">
            <form id="form_setting_profil" class="flex flex-col gap-4" novalidate>
                @csrf
                <input type="hidden" id="profil_foto" name="foto" value="{{ $profile->foto ?? '' }}" />
                <input type="hidden" name="jabatan" value="{{ $profile->jabatan }}" />

                <div class="grid sm:grid-cols-3 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="kt-form-label text-sm" for="gelarDepan">Gelar Depan</label>
                        <input type="text" id="gelarDepan" name="gelarDepan" class="kt-input" value="{{ $profile->gelar_depan }}" />
                    </div>
                    <div class="flex flex-col gap-1.5 sm:col-span-2">
                        <label class="kt-form-label text-sm" for="namaLengkap">Nama Lengkap</label>
                        <input type="text" id="namaLengkap" name="namaLengkap" class="kt-input" value="{{ $profile->nama_lengkap }}" required />
                    </div>
                </div>

                <div class="grid sm:grid-cols-3 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="kt-form-label text-sm" for="gelarBelakang">Gelar Belakang</label>
                        <input type="text" id="gelarBelakang" name="gelarBelakang" class="kt-input" value="{{ $profile->gelar_belakang }}" />
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="kt-form-label text-sm" for="kelamin">Jenis Kelamin</label>
                        <select id="kelamin" name="kelamin" class="kt-select">
                            <option value="L" @selected($profile->kelamin === 'L')>Laki-laki</option>
                            <option value="P" @selected($profile->kelamin === 'P')>Perempuan</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="kt-form-label text-sm" for="noHp">No. HP</label>
                        <input type="text" id="noHp" name="noHp" class="kt-input" value="{{ $profile->no_hp }}" />
                    </div>
                </div>

                <div class="flex justify-end pt-3 border-t border-border">
                    <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan Perubahan</button>
                </div>
            </form>
        </x-card>
    </div>
</div>
