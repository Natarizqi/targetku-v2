@extends('layouts.auth')

@section('title', 'Registrasi Instansi')
@section('auth_aside_title', 'Daftarkan instansi Anda untuk mulai menggunakan TargetKu')
@section('auth_aside_description', 'Lengkapi data instansi, unggah surat pernyataan, dan buat akun administrator instansi. Tim kami akan memverifikasi pengajuan Anda.')

@section('content')
    <div class="kt-card">
        <form action="{{ route('registrasi.store') }}" method="POST" class="kt-card-content flex flex-col gap-4 p-7 sm:p-8" id="registrasi_form" novalidate>
            @csrf

            <div class="flex flex-col gap-1">
                <h1 class="text-xl font-semibold text-mono leading-tight">Registrasi Instansi</h1>
                <p class="text-sm text-secondary-foreground">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="kt-link font-medium">Masuk di sini</a>
                </p>
            </div>

            @if(!empty($pesan_user))
                <div class="rounded-lg border border-border bg-muted/40 px-4 py-3 text-xs text-secondary-foreground leading-relaxed">
                    {{ $pesan_user }}
                </div>
            @endif

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm font-medium text-mono" for="nama_instansi">Nama Instansi</label>
                <input id="nama_instansi" name="nama_instansi" type="text" class="kt-input" placeholder="Contoh: RSUD / Dinas / Perusahaan" required />
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm font-medium text-mono" for="telepon">Nomor Telepon</label>
                    <input id="telepon" name="telepon" type="text" class="kt-input tabular-nums" placeholder="0812xxxxxxxx" required />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm font-medium text-mono" for="email">Email Instansi</label>
                    <input id="email" name="email" type="email" class="kt-input" placeholder="admin@instansi.id" required />
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm font-medium text-mono" for="username_regis">Username Akun</label>
                <input id="username_regis" name="username_regis" type="text" class="kt-input" placeholder="Tanpa spasi, misal: rsud_maju" required />
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm font-medium text-mono" for="password">Password</label>
                    <input id="password" name="password" type="password" class="kt-input" placeholder="Minimal 8 karakter" required />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm font-medium text-mono" for="password_confirmation">Konfirmasi Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" class="kt-input" placeholder="Ulangi password" required />
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm font-medium text-mono" for="data_upload_surat">Surat Pernyataan</label>
                <div class="rounded-lg border border-dashed border-border p-4 bg-muted/20 flex flex-col gap-2">
                    <input id="data_upload_surat" type="file" class="text-xs text-secondary-foreground file:me-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-border file:bg-card file:text-xs file:font-medium file:text-foreground" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" />
                    <span class="text-2xs text-muted-foreground">Format: PDF, DOC, DOCX, JPG, atau PNG (maksimal 5 MB).</span>
                    <div id="upload_status" class="text-xs text-foreground bg-card border border-border rounded-md px-3 py-2 hidden items-center justify-between gap-2">
                        <span id="upload_filename_label" class="truncate font-medium"></span>
                        <button type="button" id="btn_hapus_surat" class="text-destructive hover:underline shrink-0">Hapus</button>
                    </div>
                </div>
                <input type="hidden" name="filename" id="filename" value="" />
            </div>

            <div class="flex flex-col gap-1">
                <label class="kt-label items-start gap-2.5">
                    <input type="checkbox" id="agree_terms" name="agree_terms" value="1" class="kt-checkbox kt-checkbox-sm mt-0.5" required />
                    <span class="text-xs text-secondary-foreground leading-relaxed">
                        Saya menyetujui
                        <button type="button" class="kt-link" onclick="App.openModal('modal_syarat')">Syarat dan Ketentuan</button>
                        serta
                        <button type="button" class="kt-link" onclick="App.openModal('modal_privasi')">Kebijakan Privasi</button>
                    </span>
                </label>
            </div>

            <button type="submit" class="kt-btn kt-btn-primary w-full justify-center mt-1">
                Kirim Registrasi
            </button>
        </form>
    </div>

    <x-modal id="modal_syarat" title="Syarat dan Ketentuan" size="max-w-[680px]">
        <div class="prose prose-sm max-w-none text-foreground">
            {!! $syaratKetentuan->isi ?? '<p class="text-sm text-secondary-foreground">Syarat dan ketentuan pengguna belum tersedia.</p>' !!}
        </div>
        <x-slot:footer>
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Tutup</button>
        </x-slot:footer>
    </x-modal>

    <x-modal id="modal_privasi" title="Kebijakan Privasi" size="max-w-[680px]">
        <div class="prose prose-sm max-w-none text-foreground">
            {!! $kebijakanPrivasi->isi ?? '<p class="text-sm text-secondary-foreground">Kebijakan privasi platform belum tersedia.</p>' !!}
        </div>
        <x-slot:footer>
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Tutup</button>
        </x-slot:footer>
    </x-modal>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const fileInput = document.getElementById('data_upload_surat');
    const filenameHidden = document.getElementById('filename');
    const uploadStatus = document.getElementById('upload_status');
    const uploadLabel = document.getElementById('upload_filename_label');
    const btnHapus = document.getElementById('btn_hapus_surat');
    const form = document.getElementById('registrasi_form');

    fileInput?.addEventListener('change', async () => {
        const file = fileInput.files?.[0];
        if (!file) return;

        const fd = new FormData();
        fd.append('data_upload_surat', file);

        try {
            const res = await fetch('{{ route('registrasi.upload') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': App.csrfToken(),
                    Accept: 'application/json',
                },
                body: fd,
            });
            const data = await res.json();
            if (res.ok && data?.response?.filename) {
                filenameHidden.value = data.response.filename;
                filenameHidden.dispatchEvent(new Event('change', { bubbles: true }));
                uploadLabel.textContent = file.name;
                uploadStatus.classList.remove('hidden');
                uploadStatus.classList.add('flex');
                App.toast('success', data.message || 'Surat pernyataan berhasil diunggah');
            } else {
                fileInput.value = '';
                App.toast('error', data.message || 'Gagal mengunggah surat pernyataan');
            }
        } catch {
            App.toast('error', 'Koneksi gagal saat mengunggah file');
        }
    });

    btnHapus?.addEventListener('click', async () => {
        const current = filenameHidden.value;
        if (!current) return;

        await fetch('{{ route('registrasi.delete') }}', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': App.csrfToken(),
                'Content-Type': 'application/json',
                Accept: 'application/json',
            },
            body: JSON.stringify({ filename: current }),
        });

        filenameHidden.value = '';
        fileInput.value = '';
        uploadStatus.classList.add('hidden');
        uploadStatus.classList.remove('flex');
        App.toast('info', 'File surat pernyataan dihapus');
    });

    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        await App.submitAjaxForm(form, {
            url: '{{ route('registrasi.store') }}',
            method: 'POST',
            onSuccess: () => {
                window.location.href = '{{ route('registrasi.verifikasi') }}';
            },
        });
    });
});
</script>
@endpush
