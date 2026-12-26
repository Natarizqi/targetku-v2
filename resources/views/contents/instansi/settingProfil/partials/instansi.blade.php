@php
    $logoBase64 = $profile->gambar_base_64_ava;
    $initials = strtoupper(substr((string) $profile->nama_instansi, 0, 2));
@endphp

<div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
    <div class="lg:col-span-4">
        <x-card title="Logo Instansi" subtitle="Tampil pada kop laporan dan dokumen">
            <div class="flex flex-col items-center gap-4 py-2">
                <div class="size-24 rounded-xl border border-border bg-muted/30 flex items-center justify-center overflow-hidden">
                    <img id="profil_avatar_img"
                         src="{{ $logoBase64 ? 'data:image/png;base64,' . $logoBase64 : '' }}"
                         alt="Logo Instansi"
                         class="w-full h-full object-contain p-2 {{ $logoBase64 ? '' : 'hidden' }}" />
                    <span id="profil_avatar_fallback" class="text-xl font-semibold text-primary {{ $logoBase64 ? 'hidden' : '' }}">{{ $initials }}</span>
                </div>
                <div class="flex flex-col items-center gap-2 w-full">
                    <input type="file" id="upload_foto_profil" class="kt-input pt-2 w-full text-xs" accept="image/*" />
                    <button type="button" id="btn_hapus_foto_profil" class="kt-btn kt-btn-outline kt-btn-xs text-destructive {{ empty($profile->logo_instansi) ? 'hidden' : '' }}">
                        Hapus Logo
                    </button>
                </div>
            </div>
        </x-card>
    </div>

    <div class="lg:col-span-8">
        <x-card title="Profil Instansi" subtitle="Perbarui identitas, kode prefix SDM, dan kontak instansi">
            <form id="form_setting_profil" class="flex flex-col gap-4" novalidate>
                @csrf
                <input type="hidden" id="profil_foto" name="foto" value="{{ $profile->logo_instansi ?? '' }}" />

                <div class="grid sm:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="kt-form-label text-sm" for="namaInstansi">Nama Instansi</label>
                        <input type="text" id="namaInstansi" name="namaInstansi" class="kt-input" value="{{ $profile->nama_instansi }}" required />
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="kt-form-label text-sm" for="kodeInstansi">Kode Instansi</label>
                        <input type="text" id="kodeInstansi" name="kodeInstansi" class="kt-input" value="{{ $profile->kode_instansi }}" required />
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="kt-form-label text-sm" for="email">Email</label>
                        <input type="email" id="email" name="email" class="kt-input" value="{{ $profile->email }}" required />
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="kt-form-label text-sm" for="telepon">Telepon</label>
                        <input type="text" id="telepon" name="telepon" class="kt-input" value="{{ $profile->telepon }}" />
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="3" class="kt-textarea">{{ $profile->alamat }}</textarea>
                </div>

                <div class="flex justify-end pt-3 border-t border-border">
                    <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan Perubahan</button>
                </div>
            </form>
        </x-card>
    </div>
</div>
