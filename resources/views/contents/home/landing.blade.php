@extends('layouts.landing')

@section('title', 'Beranda — TargetKu')

@section('content')
    @if(session('error-login') || $errors->any())
        <div class="border-b border-destructive/20 bg-destructive/5">
            <div class="kt-container-fixed py-3 flex flex-wrap items-center justify-between gap-3 text-sm text-destructive">
                <div class="flex items-center gap-2">
                    <i class="ki-filled ki-information-2 text-base shrink-0"></i>
                    <span>
                        {{ session('error-login') ?? $errors->first() }}
                    </span>
                </div>
                <a href="{{ route('login') }}" class="font-medium underline">Coba masuk lagi</a>
            </div>
        </div>
    @endif

    {{-- Hero Section --}}
    <section class="border-b border-border">
        <div class="kt-container-fixed py-16 lg:py-24">
            <div class="grid lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-6 flex flex-col gap-6">
                    <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-medium tracking-tight text-mono leading-[1.15]">
                        Kelola program kerja, KPI, dan realisasi anggaran dalam satu sistem
                    </h1>
                    <p class="text-base text-secondary-foreground leading-relaxed max-w-xl">
                        TargetKu membantu instansi dan tim manajemen menyusun indikator kinerja utama, memantau progres pekerjaan per unit kerja, serta menyiapkan laporan monitoring dan evaluasi secara akurat.
                    </p>
                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        @auth
                            <a href="{{ route('home.index') }}" class="kt-btn kt-btn-primary">
                                Buka Dashboard
                                <i class="ki-filled ki-right text-xs"></i>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="kt-btn kt-btn-primary">
                                Masuk ke Dashboard
                                <i class="ki-filled ki-right text-xs"></i>
                            </a>
                            <a href="{{ route('registrasi.form') }}" class="kt-btn kt-btn-outline">
                                Daftar Instansi Baru
                            </a>
                        @endauth
                    </div>
                </div>

                {{-- Structured Product Preview --}}
                <div class="lg:col-span-6">
                    <div class="kt-card overflow-hidden border border-border">
                        <div class="h-1 w-full bg-[#F5B818]"></div>
                        <div class="px-5 py-3.5 border-b border-border bg-muted/30 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="size-2 rounded-full bg-primary"></span>
                                <span class="text-xs font-medium text-foreground">Ringkasan Kinerja Instansi — {{ date('Y') }}</span>
                            </div>
                            <span class="text-xs text-muted-foreground tabular-nums">Tahun Anggaran {{ date('Y') }}</span>
                        </div>
                        <div class="p-5 flex flex-col gap-5">
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div class="rounded-lg border border-border p-3.5 bg-background">
                                    <div class="text-xs text-muted-foreground">Program Kerja</div>
                                    <div class="mt-1.5 text-xl font-medium text-mono tabular-nums">24</div>
                                    <div class="mt-1 text-[11px] text-secondary-foreground">18 berjalan · 6 selesai</div>
                                </div>
                                <div class="rounded-lg border border-border p-3.5 bg-background">
                                    <div class="text-xs text-muted-foreground">Capaian KPI</div>
                                    <div class="mt-1.5 text-xl font-medium text-primary tabular-nums">86,4%</div>
                                    <div class="mt-1 text-[11px] text-secondary-foreground">dari 12 indikator</div>
                                </div>
                                <div class="rounded-lg border border-border p-3.5 bg-background">
                                    <div class="text-xs text-muted-foreground">Serapan Biaya</div>
                                    <div class="mt-1.5 text-xl font-medium text-mono tabular-nums">72,1%</div>
                                    <div class="mt-1 text-[11px] text-secondary-foreground">sesuai pagu aktif</div>
                                </div>
                            </div>

                            <div class="rounded-lg border border-border divide-y divide-border">
                                <div class="px-4 py-3 flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="text-sm font-medium text-foreground truncate">Digitalisasi Layanan Administrasi</div>
                                        <div class="text-xs text-muted-foreground">Unit Sistem Informasi · 12/15 pekerjaan</div>
                                    </div>
                                    <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-primary shrink-0">Berjalan</span>
                                </div>
                                <div class="px-4 py-3 flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="text-sm font-medium text-foreground truncate">Peningkatan Kompetensi SDM Triwulan II</div>
                                        <div class="text-xs text-muted-foreground">Unit Pengembangan SDM · 9/9 pekerjaan</div>
                                    </div>
                                    <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-success shrink-0">Selesai</span>
                                </div>
                                <div class="px-4 py-3 flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="text-sm font-medium text-foreground truncate">Audit Mutu Internal &amp; Kepatuhan</div>
                                        <div class="text-xs text-muted-foreground">Unit Penjaminan Mutu · 5/8 pekerjaan</div>
                                    </div>
                                    <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-warning shrink-0">Pending</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Features Section --}}
    <section id="fitur" class="border-b border-border bg-muted/20">
        <div class="kt-container-fixed py-16">
            <div class="max-w-xl mb-10">
                <h2 class="text-2xl font-medium text-mono">Dirancang untuk pelaksanaan kinerja yang terukur</h2>
                <p class="mt-2 text-sm text-secondary-foreground">
                    Setiap pekerjaan terhubung langsung ke target KPI, penanggung jawab unit kerja, dan alokasi anggarannya.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                <div class="kt-card p-6 flex flex-col gap-3">
                    <div class="size-9 rounded-lg bg-muted flex items-center justify-center text-foreground">
                        <i class="ki-filled ki-briefcase text-lg"></i>
                    </div>
                    <h3 class="text-base font-medium text-mono">Program Kerja &amp; Pekerjaan</h3>
                    <p class="text-sm text-secondary-foreground leading-relaxed">
                        Pecah program kerja menjadi daftar pekerjaan lengkap dengan batas waktu, prioritas, validasi, biaya, dan dokumen pendukung.
                    </p>
                </div>

                <div class="kt-card p-6 flex flex-col gap-3">
                    <div class="size-9 rounded-lg bg-muted flex items-center justify-center text-foreground">
                        <i class="ki-filled ki-chart-line-up text-lg"></i>
                    </div>
                    <h3 class="text-base font-medium text-mono">Area Kinerja Utama &amp; KPI</h3>
                    <p class="text-sm text-secondary-foreground leading-relaxed">
                        Tetapkan bobot, target, satuan pengukuran, dan hubungkan setiap KPI dengan program kerja untuk menghitung skor akhir otomatis.
                    </p>
                </div>

                <div class="kt-card p-6 flex flex-col gap-3">
                    <div class="size-9 rounded-lg bg-muted flex items-center justify-center text-foreground">
                        <i class="ki-filled ki-document text-lg"></i>
                    </div>
                    <h3 class="text-base font-medium text-mono">Monev, E-Dokumen &amp; Ekspor</h3>
                    <p class="text-sm text-secondary-foreground leading-relaxed">
                        Pantau laporan berdasarkan manajemen, program kerja, maupun KPI dan unduh rekap dalam format Excel atau PDF kapan saja.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Workflow Section --}}
    <section id="alur" class="border-b border-border">
        <div class="kt-container-fixed py-16">
            <div class="max-w-xl mb-10">
                <h2 class="text-2xl font-medium text-mono">Alur kerja yang jelas dari perencanaan sampai evaluasi</h2>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="flex flex-col gap-2">
                    <span class="text-xs font-medium text-muted-foreground tabular-nums">01</span>
                    <h3 class="text-base font-medium text-mono">Registrasi &amp; Struktur Organisasi</h3>
                    <p class="text-sm text-secondary-foreground leading-relaxed">
                        Daftarkan instansi, atur unit kerja, jabatan pegawai, serta hak akses masing-masing pengguna manajemen.
                    </p>
                </div>
                <div class="flex flex-col gap-2">
                    <span class="text-xs font-medium text-muted-foreground tabular-nums">02</span>
                    <h3 class="text-base font-medium text-mono">Penetapan KPI &amp; Program Kerja</h3>
                    <p class="text-sm text-secondary-foreground leading-relaxed">
                        Susun Area Kinerja Utama, target KPI tahunan, dan jadwalkan program kerja beserta penanggung jawabnya.
                    </p>
                </div>
                <div class="flex flex-col gap-2">
                    <span class="text-xs font-medium text-muted-foreground tabular-nums">03</span>
                    <h3 class="text-base font-medium text-mono">Eksekusi, Validasi &amp; Pelaporan</h3>
                    <p class="text-sm text-secondary-foreground leading-relaxed">
                        Catat progres pekerjaan, realisasi biaya, diskusi forum, lampiran dokumen, lalu cetak laporan monev periodik.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Modules Section --}}
    <section id="modul" class="bg-muted/20">
        <div class="kt-container-fixed py-16 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
            <div class="max-w-xl">
                <h2 class="text-2xl font-medium text-mono">Siap mulai mengelola kinerja instansi Anda</h2>
                <p class="mt-2 text-sm text-secondary-foreground">
                    Masuk menggunakan akun yang sudah terdaftar atau ajukan registrasi instansi baru untuk mendapatkan akses penuh ke dashboard.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('login') }}" class="kt-btn kt-btn-primary">
                    Masuk Sekarang
                </a>
                <a href="{{ route('registrasi.form') }}" class="kt-btn kt-btn-outline">
                    Registrasi Instansi
                </a>
            </div>
        </div>
    </section>
@endsection
