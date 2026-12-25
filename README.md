# TargetKu v2

Aplikasi manajemen **Program Kerja, Eksekusi Pekerjaan, Anggaran, dan KPI** berbasis web untuk instansi dan tim manajemen. Dibangun ulang dengan **Laravel 13**, **Livewire 4**, **Tailwind CSS v4**, dan antarmuka **Metronic 9.6.0 Tailwind (Demo 1 — Light/Dark Mode)**.

---

## Tech Stack

| Lapisan | Teknologi |
| --- | --- |
| **Backend** | PHP 8.4, Laravel 13, MySQL 8 |
| **Interaktivitas** | Livewire 4 (`App\Livewire\*`), Yajra DataTables 13, Ziggy 2 |
| **Frontend & UI** | Metronic 9.6.0 Tailwind (Demo 1), Tailwind CSS v4, Vite 8, ApexCharts |
| **Akses & Keamanan** | Spatie Laravel Permission 8, Custom `CheckPermission` & `CheckAksesProker`, Google reCAPTCHA (`anhskohbo/no-captcha`) |
| **Ekspor Dokumen** | Maatwebsite Excel 4 (`xlsx`), Barryvdh DomPDF 3 (`pdf`) |
| **QA & Pengujian** | PHPUnit 12, Laravel Pint, Playwright (Chromium) |

---

## Modul Utama

- **Publik & Autentikasi:** Landing page, Login (reCAPTCHA), Registrasi Instansi + unggah surat pernyataan, & halaman status verifikasi.
- **Dashboard:** Ringkasan KPI, distribusi status program kerja (ApexCharts), daftar program kerja berjalan, anggaran terbesar, & ringkasan instansi.
- **User, Role, Permission & Menu:** Manajemen akun pengguna, ganti password, grup permission, route permission, role matrix (Livewire), & struktur menu dinamis.
- **Instansi, SDM, E-Dokumen & Forum:** Data instansi & masa aktif subscribe, manajemen SDM (termasuk impor Excel), pengaturan profil, master jabatan & unit kerja, repositori E-Dokumen, serta forum diskusi & komentar (Livewire).
- **KPI & Master KPI:** Master Area Kinerja Utama, Master Nama KPI, Data KPI (+ ekspor Excel/PDF), & Detail KPI (rangkuman & progres program kerja terkait).
- **Program Kerja & Eksekusi Pekerjaan:** Master jenis & prioritas pekerjaan, Semua Program Kerja (+ statistik Livewire & ekspor), serta 8 sub-tab per Program Kerja (*Ringkasan, Pekerjaan + impor/validasi, Aktifitas, Anggaran, Dokumen, KPI, Unit Kerja, Pengaturan*).
- **Laporan & Ekspor:** Laporan Monev Aktifitas (per manajemen), Laporan Program Kerja (distribusi bulanan & serapan anggaran), & Laporan Pencapaian KPI — masing-masing mendukung ekspor **Excel** dan **PDF**.
- **Pengaturan & Katalog:** Pengaturan tampilan (logo/favicon), pesan sistem, syarat & kebijakan (*Term*), paket subscribe instansi & manajemen, promosi produk, premium bonus, & panduan sistem.

---

## Prasyarat

- PHP `>= 8.3` (rekomendasi PHP `8.4` / Docker container)
- Composer `2.x`
- Node.js `>= 20` & npm
- MySQL `8.0+`

---

## Instalasi & Setup Lokal

1. **Clone repositori & masuk ke direktori proyek**
   ```bash
   git clone https://github.com/Natarizqi/targetku-v2.git
   cd targetku-v2
   ```

2. **Install dependensi PHP & JavaScript**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database (`DB_*`), `APP_URL`, serta kredensial reCAPTCHA (`NOCAPTCHA_SITEKEY`, `NOCAPTCHA_SECRET`) pada file `.env`.

4. **Migrasi database & seeder awal**
   ```bash
   php artisan migrate
   php artisan storage:link
   ```
   Jalankan seeder modul yang dibutuhkan (User, Instansi, KPI, Proker, Setting) melalui `php artisan db:seed --class=...`.

5. **Build aset frontend**
   ```bash
   # Development (HMR)
   npm run dev

   # Production build
   npm run build
   ```

---

## Struktur Utama

```text
app/
├── Exports/              # Export Excel & PDF (KPI, Proker, Laporan)
├── Helpers/              # GlobalHelpers & Helpers (format rupiah, tanggal, progress)
├── Http/
│   ├── Controllers/
│   │   ├── Datatables/   # Server-side Yajra DataTables invokable controllers
│   │   └── Web/          # Controllers per modul (Home, User, Instansi, Kpi, ProgramKerja, Setting)
│   └── Middleware/       # CheckPermission, CheckUserExpired, CheckAksesProgramKerja
├── Livewire/             # 30 komponen Livewire 4 (Instansi, Kpi, ProgramKerja, Setting, User)
└── Models/
    ├── Concerns/         # Trait model (CheckInstansiManajemen)
    └── Scopes/           # Global Scopes (CheckInstansi, CheckAksesProker, dll.)

public/assets/
├── media/                # Logo default TargetKu, avatar default, template impor Excel & surat
└── metronic/             # Aset Metronic 9.6.0 Tailwind yang telah dirampingkan (CSS, JS, vendors aktif)

resources/
├── css/app.css           # Tailwind CSS v4 (tanpa Preflight) + styling DataTables & toast
├── js/app.js             # Helper global window.App (AJAX form, modal, toast, tema Light/Dark)
└── views/
    ├── auth/             # Login
    ├── components/       # Komponen Blade reusable (page-header, card, stat-card, modal, datatable-card, dll.)
    ├── contents/         # Seluruh halaman modul aplikasi
    ├── layouts/          # Master layouts (app, auth, landing) & partials (sidebar, header, footer, toast)
    └── livewire/         # View komponen Livewire 4
```

---

## Pengujian & Kualitas Kode

```bash
# Jalankan unit & feature test
php artisan test

# Validasi kompilasi seluruh Blade view
php artisan view:cache

# Format kode PHP dengan Laravel Pint
./vendor/bin/pint --test
```

---

## Lisensi

Hak cipta milik **Jaya Institute Indonesia**. Proyek ini menggunakan kerangka kerja [Laravel](https://laravel.com) berlisensi [MIT](https://opensource.org/licenses/MIT).
