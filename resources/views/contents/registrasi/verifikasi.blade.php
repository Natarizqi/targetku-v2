@extends('layouts.auth')

@section('title', 'Menunggu Verifikasi')
@section('auth_aside_title', 'Pengajuan registrasi instansi Anda sedang diproses')
@section('auth_aside_description', 'Administrator sistem akan memeriksa data dan surat pernyataan instansi Anda sebelum mengaktifkan akun.')

@section('content')
    <div class="kt-card">
        <div class="kt-card-content p-7 sm:p-8 flex flex-col gap-5">
            <div class="size-11 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                <i class="ki-filled ki-check-circle text-2xl"></i>
            </div>

            <div class="flex flex-col gap-1.5">
                <h1 class="text-xl font-medium text-mono">Registrasi Berhasil Dikirim</h1>
                <p class="text-sm text-secondary-foreground leading-relaxed">
                    Terima kasih telah mendaftar di TargetKu. Akun instansi Anda saat ini berstatus menunggu verifikasi administrator. Setelah disetujui, Anda dapat masuk menggunakan username dan password yang telah didaftarkan.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 pt-2">
                <a href="{{ route('login') }}" class="kt-btn kt-btn-primary">
                    Ke Halaman Masuk
                </a>
                <a href="{{ route('landing.index') }}" class="kt-btn kt-btn-outline">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
@endsection
