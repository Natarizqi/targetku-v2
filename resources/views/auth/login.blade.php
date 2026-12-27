@extends('layouts.auth')

@section('title', 'Masuk')
@section('auth_aside_title', 'Pantau program kerja, KPI, dan realisasi anggaran dalam satu ruang kerja')
@section('auth_aside_description', 'Masuk dengan akun instansi atau manajemen Anda untuk melihat progres pekerjaan, validasi tugas, dan laporan kinerja terbaru.')

@section('content')
    @php
        $lockoutSeconds = (int) session('lockout_seconds', 0);
        $useLocalCaptcha = $useLocalCaptcha ?? ! (config('captcha.enabled', true) && config('captcha.sitekey'));
    @endphp

    <div class="kt-card">
        <form action="{{ route('login') }}" method="POST" class="kt-card-content flex flex-col gap-5 p-7 sm:p-8" id="login_form" novalidate>
            @csrf

            {{-- Honeypot anti-bot field (hidden from real users) --}}
            <div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;opacity:0;pointer-events:none;" aria-hidden="true">
                <label for="website_url">Website</label>
                <input id="website_url" name="website_url" type="text" value="" tabindex="-1" autocomplete="off" />
            </div>

            <div class="flex flex-col gap-1">
                <h1 class="text-xl font-medium text-mono leading-tight">Masuk ke TargetKu</h1>
                <p class="text-sm text-secondary-foreground">
                    Belum punya akun instansi?
                    <a href="{{ route('registrasi.form') }}" class="kt-link font-medium">Daftar di sini</a>
                </p>
            </div>

            @if(session('error-login'))
                <div class="rounded-lg border border-destructive/30 bg-destructive/10 px-4 py-3 text-sm text-destructive flex items-start gap-2.5"
                     id="login_error_banner"
                     @if($lockoutSeconds > 0) data-lockout-seconds="{{ $lockoutSeconds }}" @endif>
                    <i class="ki-filled ki-shield-cross text-base shrink-0 mt-0.5"></i>
                    <div class="flex flex-col gap-1">
                        <span>{{ session('error-login') }}</span>
                        @if($lockoutSeconds > 0)
                            <span class="text-xs font-medium tabular-nums">
                                Dapat mencoba lagi dalam <strong id="lockout_countdown">{{ $lockoutSeconds }}</strong> detik.
                            </span>
                        @endif
                    </div>
                </div>
            @endif

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm font-normal text-mono" for="username">No. Register / Username</label>
                <input id="username"
                       name="username"
                       type="text"
                       value="{{ old('username') }}"
                       maxlength="100"
                       class="kt-input @error('username') is-invalid @enderror"
                       placeholder="Masukkan No. Register (mis. RSUD-HB-01 / SDM-2026-001)"
                       autocomplete="username"
                       required
                       autofocus />
                @error('username')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <div class="flex items-center justify-between gap-2">
                    <label class="kt-form-label text-sm font-normal text-mono mb-0" for="password">Password</label>
                    <button type="button"
                            id="btn_forgot_password_info"
                            aria-expanded="false"
                            aria-controls="forgot_password_notice"
                            class="text-xs font-medium text-primary hover:underline cursor-pointer">
                        Lupa password?
                    </button>
                </div>
                <div class="kt-input @error('password') is-invalid @enderror" data-kt-toggle-password="true">
                    <input id="password"
                           name="password"
                           type="password"
                           maxlength="128"
                           placeholder="Masukkan password"
                           autocomplete="current-password"
                           required />
                    <button type="button"
                            class="kt-btn kt-btn-sm kt-btn-ghost kt-btn-icon bg-transparent! -me-1.5"
                            data-kt-toggle-password-trigger="true"
                            aria-label="Tampilkan atau sembunyikan password">
                        <span class="kt-toggle-password-active:hidden">
                            <i class="ki-filled ki-eye text-muted-foreground"></i>
                        </span>
                        <span class="hidden kt-toggle-password-active:block">
                            <i class="ki-filled ki-eye-slash text-muted-foreground"></i>
                        </span>
                    </button>
                </div>
                @error('password')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
                <div id="forgot_password_notice"
                     class="hidden mt-1 rounded-lg border border-border bg-muted/40 px-3.5 py-2.5 text-xs text-secondary-foreground leading-relaxed">
                    <div class="flex items-start gap-2">
                        <i class="ki-filled ki-information-2 text-primary text-sm shrink-0 mt-0.5"></i>
                        <span>
                            Reset password dilakukan secara manual demi keamanan akun. Silakan hubungi
                            <strong class="text-mono font-medium">Admin Instansi</strong> atau
                            <strong class="text-mono font-medium">Super Admin</strong>
                            untuk mereset password Anda.
                        </span>
                    </div>
                </div>
            </div>

            @if($useLocalCaptcha)
                <div class="flex flex-col gap-2">
                    <div class="flex items-center justify-between">
                        <label class="kt-form-label text-sm font-normal text-mono mb-0" for="captcha_code">Kode Keamanan</label>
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
                               class="kt-input h-[48px] grow uppercase tracking-widest font-mono text-center @error('captcha_code') is-invalid @enderror"
                               placeholder="5 karakter"
                               autocomplete="off"
                               spellcheck="false"
                               required />
                    </div>
                    @error('captcha_code')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            @elseif(config('captcha.enabled', true) && config('captcha.sitekey'))
                <div class="flex flex-col gap-1">
                    {!! NoCaptcha::display() !!}
                    @error('g-recaptcha-response')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            @endif

            <button type="submit"
                    id="btn_login_submit"
                    class="kt-btn kt-btn-primary w-full justify-center"
                    @disabled($lockoutSeconds > 0)>
                @if($lockoutSeconds > 0)
                    Tunggu ({{ $lockoutSeconds }}d)
                @else
                    Masuk
                @endif
            </button>

            <div class="flex items-center justify-center gap-1.5 text-[11px] text-muted-foreground pt-1">
                <i class="ki-filled ki-shield-tick text-xs"></i>
                <span>Dilindungi verifikasi CAPTCHA, pembatasan percobaan &amp; audit sesi</span>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    @if(! $useLocalCaptcha && config('captcha.enabled', true) && config('captcha.sitekey'))
        {!! NoCaptcha::renderJs() !!}
    @endif
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('login_form');
            const submitBtn = document.getElementById('btn_login_submit');
            const banner = document.getElementById('login_error_banner');
            const countdownEl = document.getElementById('lockout_countdown');
            const refreshBtn = document.getElementById('btn_refresh_captcha');
            const refreshIcon = document.getElementById('captcha_refresh_icon');
            const captchaImg = document.getElementById('captcha_image');
            const captchaInput = document.getElementById('captcha_code');
            const forgotBtn = document.getElementById('btn_forgot_password_info');
            const forgotNotice = document.getElementById('forgot_password_notice');

            forgotBtn?.addEventListener('click', () => {
                if (!forgotNotice) return;
                const isHidden = forgotNotice.classList.toggle('hidden');
                forgotBtn.setAttribute('aria-expanded', String(!isHidden));
            });

            refreshBtn?.addEventListener('click', async () => {
                refreshBtn.disabled = true;
                refreshIcon?.classList.add('animate-spin');
                try {
                    const res = await fetch('{{ route('login.captcha') }}', {
                        headers: { Accept: 'application/json' },
                        cache: 'no-store',
                    });
                    const data = await res.json();
                    if (data.image && captchaImg) {
                        captchaImg.src = data.image;
                        if (captchaInput) {
                            captchaInput.value = '';
                            captchaInput.focus();
                        }
                    }
                } finally {
                    refreshBtn.disabled = false;
                    refreshIcon?.classList.remove('animate-spin');
                }
            });

            if (banner && submitBtn) {
                let remaining = parseInt(banner.getAttribute('data-lockout-seconds') || '0', 10);
                if (remaining > 0) {
                    const timer = setInterval(() => {
                        remaining -= 1;
                        if (remaining <= 0) {
                            clearInterval(timer);
                            submitBtn.disabled = false;
                            submitBtn.textContent = 'Masuk';
                            if (countdownEl) countdownEl.textContent = '0';
                        } else {
                            submitBtn.textContent = `Tunggu (${remaining}d)`;
                            if (countdownEl) countdownEl.textContent = String(remaining);
                        }
                    }, 1000);
                }
            }

            form?.addEventListener('submit', () => {
                if (submitBtn && !submitBtn.disabled) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="ki-filled ki-arrows-circle animate-spin text-sm"></i> Memverifikasi...';
                }
            });
        });
    </script>
@endpush
