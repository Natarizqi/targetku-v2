@extends('layouts.auth')

@section('title', 'Masuk')
@section('auth_aside_title', 'Pantau program kerja, KPI, dan realisasi anggaran dalam satu ruang kerja')
@section('auth_aside_description', 'Masuk dengan akun instansi atau manajemen Anda untuk melihat progres pekerjaan, validasi tugas, dan laporan kinerja terbaru.')

@section('content')
    <div class="kt-card">
        <form action="{{ route('login') }}" method="POST" class="kt-card-content flex flex-col gap-5 p-7 sm:p-8" id="login_form">
            @csrf

            <div class="flex flex-col gap-1">
                <h1 class="text-xl font-medium text-mono leading-tight">Masuk ke TargetKu</h1>
                <p class="text-sm text-secondary-foreground">
                    Belum punya akun instansi?
                    <a href="{{ route('registrasi.form') }}" class="kt-link font-medium">Daftar di sini</a>
                </p>
            </div>

            @if(session('error-login'))
                <div class="rounded-lg border border-destructive/30 bg-destructive/10 px-4 py-3 text-sm text-destructive">
                    {{ session('error-login') }}
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-lg border border-destructive/30 bg-destructive/10 px-4 py-3 text-sm text-destructive">
                    <ul class="list-disc ps-4 space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm font-normal text-mono" for="username">Username</label>
                <input id="username"
                       name="username"
                       type="text"
                       value="{{ old('username') }}"
                       class="kt-input @error('username') is-invalid @enderror"
                       placeholder="Masukkan username"
                       autocomplete="username"
                       required
                       autofocus />
                @error('username')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm font-normal text-mono" for="password">Password</label>
                <div class="kt-input @error('password') is-invalid @enderror" data-kt-toggle-password="true">
                    <input id="password"
                           name="password"
                           type="password"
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
            </div>

            @if(config('captcha.enabled', true) && config('captcha.sitekey'))
                <div class="flex flex-col gap-1">
                    {!! NoCaptcha::display() !!}
                    @error('g-recaptcha-response')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            @endif

            <button type="submit" class="kt-btn kt-btn-primary w-full justify-center">
                Masuk
            </button>
        </form>
    </div>
@endsection

@if(config('captcha.enabled', true) && config('captcha.sitekey'))
    @push('scripts')
        {!! NoCaptcha::renderJs() !!}
    @endpush
@endif
