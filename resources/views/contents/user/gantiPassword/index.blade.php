@extends('layouts.app')

@section('title', 'Ganti Password')

@section('content')
    <x-page-header title="Ganti Password" subtitle="Perbarui kata sandi akun Anda secara berkala untuk menjaga keamanan akses" />

    <div class="max-w-lg">
        <x-card title="Perbarui Kata Sandi" subtitle="Verifikasi password lama lalu gunakan minimal 8 karakter kombinasi huruf dan angka">
            <form id="form_ganti_password" action="{{ route('ganti-password.store') }}" method="POST" class="flex flex-col gap-4">
                @csrf

                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="current_password">Password Saat Ini</label>
                    <div class="kt-input" data-kt-toggle-password="true">
                        <input id="current_password" name="current_password" type="password" placeholder="Masukkan password saat ini" required />
                        <button type="button" class="kt-btn kt-btn-sm kt-btn-ghost kt-btn-icon bg-transparent! -me-1.5" data-kt-toggle-password-trigger="true">
                            <span class="kt-toggle-password-active:hidden"><i class="ki-filled ki-eye text-muted-foreground"></i></span>
                            <span class="hidden kt-toggle-password-active:block"><i class="ki-filled ki-eye-slash text-muted-foreground"></i></span>
                        </button>
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="password">Password Baru</label>
                    <div class="kt-input" data-kt-toggle-password="true">
                        <input id="password" name="password" type="password" placeholder="Minimal 8 karakter" required />
                        <button type="button" class="kt-btn kt-btn-sm kt-btn-ghost kt-btn-icon bg-transparent! -me-1.5" data-kt-toggle-password-trigger="true">
                            <span class="kt-toggle-password-active:hidden"><i class="ki-filled ki-eye text-muted-foreground"></i></span>
                            <span class="hidden kt-toggle-password-active:block"><i class="ki-filled ki-eye-slash text-muted-foreground"></i></span>
                        </button>
                    </div>
                    <div class="flex flex-col gap-1 pt-1">
                        <div class="grid grid-cols-4 gap-1.5">
                            <div data-pw-bar="1" class="h-1 rounded-full bg-muted transition-colors"></div>
                            <div data-pw-bar="2" class="h-1 rounded-full bg-muted transition-colors"></div>
                            <div data-pw-bar="3" class="h-1 rounded-full bg-muted transition-colors"></div>
                            <div data-pw-bar="4" class="h-1 rounded-full bg-muted transition-colors"></div>
                        </div>
                        <span id="pw_strength_label" class="text-2xs text-muted-foreground">Kekuatan password: belum diisi</span>
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="password_confirmation">Konfirmasi Password Baru</label>
                    <div class="kt-input" data-kt-toggle-password="true">
                        <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Ulangi password baru" required />
                        <button type="button" class="kt-btn kt-btn-sm kt-btn-ghost kt-btn-icon bg-transparent! -me-1.5" data-kt-toggle-password-trigger="true">
                            <span class="kt-toggle-password-active:hidden"><i class="ki-filled ki-eye text-muted-foreground"></i></span>
                            <span class="hidden kt-toggle-password-active:block"><i class="ki-filled ki-eye-slash text-muted-foreground"></i></span>
                        </button>
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">
                        Simpan Password
                    </button>
                </div>
            </form>
        </x-card>
    </div>
@endsection

@push('scripts')
    @include('contents.user.gantiPassword.js.form')
@endpush
