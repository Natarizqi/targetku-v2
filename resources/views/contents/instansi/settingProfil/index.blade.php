@extends('layouts.app')

@section('title', 'Pengaturan Profil')

@section('content')
    @php
        $authUser = auth()->user();
        $authUser->loadMissing('user');
        $profile = $authUser->user;
        $userType = $authUser->user_type;
    @endphp

    <x-page-header title="Pengaturan Profil" subtitle="Perbarui informasi profil akun dan foto atau logo Anda" />

    <div class="max-w-2xl">
        @if($userType === 'App\Models\DataInstansi' && $profile)
            <x-card title="Profil Instansi" subtitle="Informasi instansi yang tampil pada laporan dan dokumen">
                <form id="form_setting_profil" class="flex flex-col gap-4">
                    @csrf
                    <input type="hidden" id="profil_foto" name="foto" value="{{ $profile->logo_instansi ?? '' }}" />

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1.5">
                            <label class="kt-form-label text-sm" for="namaInstansi">Nama Instansi</label>
                            <input type="text" id="namaInstansi" name="namaInstansi" class="kt-input" value="{{ $profile->nama_instansi }}" required />
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label class="kt-form-label text-sm" for="kodeInstansi">Kode Instansi</label>
                            <input type="text" id="kodeInstansi" name="kodeInstansi" class="kt-input" value="{{ $profile->kode_instansi }}" />
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1.5">
                            <label class="kt-form-label text-sm" for="telepon">Telepon</label>
                            <input type="text" id="telepon" name="telepon" class="kt-input" value="{{ $profile->telepon }}" />
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label class="kt-form-label text-sm" for="email">Email</label>
                            <input type="email" id="email" name="email" class="kt-input" value="{{ $profile->email }}" required />
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="kt-form-label text-sm" for="alamat">Alamat</label>
                        <textarea id="alamat" name="alamat" rows="3" class="kt-textarea">{{ $profile->alamat }}</textarea>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="kt-form-label text-sm" for="upload_foto_profil">Logo Instansi</label>
                        <div class="flex flex-wrap items-center gap-3">
                            <input type="file" id="upload_foto_profil" class="kt-input pt-2 max-w-sm" accept="image/*" />
                            <button type="button" id="btn_hapus_foto_profil" class="kt-btn kt-btn-outline kt-btn-sm {{ empty($profile->logo_instansi) ? 'hidden' : '' }}">
                                Hapus Logo
                            </button>
                        </div>
                    </div>

                    <div class="flex justify-end pt-3 border-t border-border">
                        <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan Perubahan</button>
                    </div>
                </form>
            </x-card>
        @elseif($userType === 'App\Models\DataManajemen' && $profile)
            <x-card title="Profil Manajemen SDM" subtitle="Perbarui data pribadi dan foto profil Anda">
                <form id="form_setting_profil" class="flex flex-col gap-4">
                    @csrf
                    <input type="hidden" id="profil_foto" name="foto" value="{{ $profile->foto ?? '' }}" />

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

                    <input type="hidden" name="jabatan" value="{{ $profile->jabatan }}" />

                    <div class="flex flex-col gap-1.5">
                        <label class="kt-form-label text-sm" for="upload_foto_profil">Foto Profil</label>
                        <div class="flex flex-wrap items-center gap-3">
                            <input type="file" id="upload_foto_profil" class="kt-input pt-2 max-w-sm" accept="image/*" />
                            <button type="button" id="btn_hapus_foto_profil" class="kt-btn kt-btn-outline kt-btn-sm {{ empty($profile->foto) ? 'hidden' : '' }}">
                                Hapus Foto
                            </button>
                        </div>
                    </div>

                    <div class="flex justify-end pt-3 border-t border-border">
                        <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan Perubahan</button>
                    </div>
                </form>
            </x-card>
        @else
            <x-card title="Akun Administrator" subtitle="Informasi akun administrator sistem">
                <div class="grid sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-xs text-muted-foreground block">Nama</span>
                        <span class="font-medium text-foreground">{{ $authUser->name }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-muted-foreground block">Username</span>
                        <span class="font-medium text-foreground">{{ $authUser->username }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-muted-foreground block">Email</span>
                        <span class="font-medium text-foreground">{{ $authUser->email }}</span>
                    </div>
                </div>
                <div class="mt-5 pt-4 border-t border-border">
                    <a href="{{ route('ganti-password.index') }}" class="kt-btn kt-btn-outline kt-btn-sm">
                        Ganti Password
                    </a>
                </div>
            </x-card>
        @endif
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form_setting_profil');
    if (!form) return;

    const fotoHidden = document.getElementById('profil_foto');
    const fileInput = document.getElementById('upload_foto_profil');
    const btnHapus = document.getElementById('btn_hapus_foto_profil');

    fileInput?.addEventListener('change', async () => {
        const file = fileInput.files?.[0];
        if (!file) return;
        const fd = new FormData();
        fd.append('file', file);
        const res = await fetch('{{ route('setting-profil.upload') }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': App.csrfToken(), Accept: 'application/json' },
            body: fd,
        });
        const data = await res.json();
        if (res.ok && data?.response?.filename) {
            fotoHidden.value = data.response.filename;
            btnHapus?.classList.remove('hidden');
            App.toast('success', data.message || 'Foto berhasil diunggah');
        } else {
            App.toast('error', data.message || 'Gagal mengunggah foto');
        }
    });

    btnHapus?.addEventListener('click', async () => {
        await fetch('{{ route('setting-profil.delete') }}', {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({ foto: fotoHidden.value }),
        });
        fotoHidden.value = '';
        if (fileInput) fileInput.value = '';
        btnHapus.classList.add('hidden');
        App.toast('info', 'Foto dihapus');
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        await App.submitAjaxForm(form, {
            url: '{{ route('setting-profil.update') }}',
            method: 'POST',
        });
    });
});
</script>
@endpush
