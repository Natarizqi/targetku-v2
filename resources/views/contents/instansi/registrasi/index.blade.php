@extends('layouts.auth')

@section('title', 'Registrasi Instansi')
@section('auth_aside_title', 'Daftarkan instansi Anda untuk mulai menggunakan TargetKu')
@section('auth_aside_description', 'Lengkapi data instansi, unggah surat pernyataan, dan buat akun administrator instansi. Tim kami akan memverifikasi pengajuan Anda.')

@section('content')
    @php
        $useLocalCaptcha = $useLocalCaptcha ?? ! (config('captcha.enabled', true) && config('captcha.sitekey'));
    @endphp

    <div class="kt-card">
        <form action="{{ route('registrasi.store') }}" method="POST" class="kt-card-content flex flex-col gap-4 p-7 sm:p-8" id="registrasi_form" novalidate>
            @csrf

            {{-- Honeypot anti-bot field (hidden from real users) --}}
            <div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;opacity:0;pointer-events:none;" aria-hidden="true">
                <label for="website_url">Website</label>
                <input id="website_url" name="website_url" type="text" value="" tabindex="-1" autocomplete="off" />
            </div>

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
                <input id="nama_instansi" name="nama_instansi" type="text" maxlength="255" class="kt-input" placeholder="Contoh: RSUD / Dinas / Perusahaan" required />
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm font-medium text-mono" for="telepon">Nomor Telepon</label>
                    <input id="telepon" name="telepon" type="text" maxlength="20" class="kt-input tabular-nums" placeholder="0812xxxxxxxx" required />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm font-medium text-mono" for="email">Email Instansi</label>
                    <input id="email" name="email" type="email" maxlength="255" class="kt-input" placeholder="admin@instansi.id" required />
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm font-medium text-mono" for="username_regis">Username Akun</label>
                <input id="username_regis" name="username_regis" type="text" maxlength="50" class="kt-input" placeholder="Tanpa spasi, misal: rsud_maju" autocomplete="username" required />
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm font-medium text-mono" for="password">Password</label>
                    <div class="kt-input" data-kt-toggle-password="true">
                        <input id="password" name="password" type="password" maxlength="128" placeholder="Min. 8 karakter" autocomplete="new-password" required />
                        <button type="button" class="kt-btn kt-btn-sm kt-btn-ghost kt-btn-icon bg-transparent! -me-1.5" data-kt-toggle-password-trigger="true" aria-label="Tampilkan atau sembunyikan password">
                            <span class="kt-toggle-password-active:hidden"><i class="ki-filled ki-eye text-muted-foreground"></i></span>
                            <span class="hidden kt-toggle-password-active:block"><i class="ki-filled ki-eye-slash text-muted-foreground"></i></span>
                        </button>
                    </div>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm font-medium text-mono" for="password_confirmation">Konfirmasi Password</label>
                    <div class="kt-input" data-kt-toggle-password="true">
                        <input id="password_confirmation" name="password_confirmation" type="password" maxlength="128" placeholder="Ulangi password" autocomplete="new-password" required />
                        <button type="button" class="kt-btn kt-btn-sm kt-btn-ghost kt-btn-icon bg-transparent! -me-1.5" data-kt-toggle-password-trigger="true" aria-label="Tampilkan atau sembunyikan konfirmasi password">
                            <span class="kt-toggle-password-active:hidden"><i class="ki-filled ki-eye text-muted-foreground"></i></span>
                            <span class="hidden kt-toggle-password-active:block"><i class="ki-filled ki-eye-slash text-muted-foreground"></i></span>
                        </button>
                    </div>
                </div>
            </div>
            <p class="text-[11px] text-muted-foreground -mt-2">Gunakan minimal 8 karakter dengan kombinasi huruf besar, huruf kecil, dan angka.</p>

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm font-medium text-mono" for="data_upload_surat">Surat Pernyataan</label>
                <div class="rounded-lg border border-dashed border-border p-4 bg-muted/20 flex flex-col gap-2">
                    <input id="data_upload_surat" type="file" class="w-full max-w-full text-xs text-secondary-foreground file:me-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-border file:bg-card file:text-xs file:font-medium file:text-foreground" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" />
                    <span class="text-2xs text-muted-foreground">Format: PDF, DOC, DOCX, JPG, atau PNG (maksimal 5 MB). Disimpan aman di penyimpanan privat.</span>
                    <div id="upload_status" class="text-xs text-foreground bg-card border border-border rounded-md px-3 py-2 hidden items-center justify-between gap-2">
                        <span id="upload_filename_label" class="truncate font-medium"></span>
                        <button type="button" id="btn_hapus_surat" class="text-destructive hover:underline shrink-0">Hapus</button>
                    </div>
                </div>
                <input type="hidden" name="filename" id="filename" value="" />
            </div>

            @if($useLocalCaptcha)
                <div class="flex flex-col gap-2">
                    <div class="flex items-center justify-between">
                        <label class="kt-form-label text-sm font-medium text-mono mb-0" for="captcha_code">Kode Keamanan</label>
                        <button type="button"
                                id="btn_refresh_captcha"
                                class="inline-flex items-center gap-1 text-xs font-medium text-primary hover:underline whitespace-nowrap shrink-0 cursor-pointer">
                            <i class="ki-filled ki-arrows-circle text-xs" id="captcha_refresh_icon"></i>
                            Muat ulang kode
                        </button>
                    </div>
                    <div class="flex items-stretch gap-2.5">
                        <div class="shrink-0 rounded-lg border border-border overflow-hidden bg-[#1E2B4B] flex items-center justify-center">
                            <img id="captcha_image"
                                 src="{{ $captchaImage ?? '' }}"
                                 alt="Kode keamanan"
                                 width="180"
                                 height="52"
                                 class="h-[46px] w-auto block select-none" />
                        </div>
                        <input id="captcha_code"
                               name="captcha_code"
                               type="text"
                               maxlength="6"
                               class="kt-input h-[48px] grow min-w-0 uppercase tracking-widest font-mono text-center"
                               placeholder="5 karakter"
                               autocomplete="off"
                               spellcheck="false"
                               required />
                    </div>
                </div>
            @elseif(config('captcha.enabled', true) && config('captcha.sitekey'))
                <div class="flex flex-col gap-1">
                    {!! NoCaptcha::display() !!}
                </div>
            @endif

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

            <div class="flex items-center justify-center gap-1.5 text-[11px] text-muted-foreground pt-1">
                <i class="ki-filled ki-shield-tick text-xs"></i>
                <span>Dilindungi verifikasi CAPTCHA, penyimpanan berkas privat &amp; pembatasan percobaan</span>
            </div>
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
    @if(! $useLocalCaptcha && config('captcha.enabled', true) && config('captcha.sitekey'))
        {!! NoCaptcha::renderJs() !!}
    @endif
    @include('contents.instansi.registrasi.js.form')
@endpush
