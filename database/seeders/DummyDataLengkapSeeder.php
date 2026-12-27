<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DummyDataLengkapSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $year = (int) date('Y');
        $superAdminId = DB::table('users')->where('username', 'superadmin')->value('id') ?? 1;

        // 1. Roles tambahan (Admin Instansi & Manajemen)
        $roleInstansi = Role::firstOrCreate(['name' => 'Admin Instansi', 'guard_name' => 'web']);
        $roleManajemen = Role::firstOrCreate(['name' => 'Manajemen', 'guard_name' => 'web']);

        // 2. Paket Subscribe Instansi & Manajemen
        $paketInstansiData = [
            ['nama_paket' => 'Paket Starter Instansi', 'lama_masa_subscribe' => 90],
            ['nama_paket' => 'Paket Profesional Instansi', 'lama_masa_subscribe' => 180],
            ['nama_paket' => 'Paket Enterprise Tahunan', 'lama_masa_subscribe' => 365],
        ];
        $paketInstansiIds = [];
        foreach ($paketInstansiData as $row) {
            DB::table('master_subscribe')->updateOrInsert(
                ['nama_paket' => $row['nama_paket']],
                array_merge($row, ['created_at' => $now, 'updated_at' => $now])
            );
            $paketInstansiIds[] = DB::table('master_subscribe')->where('nama_paket', $row['nama_paket'])->value('id');
        }

        $paketManajemenData = [
            ['nama_paket' => 'Manajemen Triwulan', 'lama_masa_subscribe' => 90],
            ['nama_paket' => 'Manajemen Semester', 'lama_masa_subscribe' => 180],
            ['nama_paket' => 'Manajemen Tahunan', 'lama_masa_subscribe' => 365],
        ];
        $paketManajemenIds = [];
        foreach ($paketManajemenData as $row) {
            DB::table('master_subscribe_manajemen')->updateOrInsert(
                ['nama_paket' => $row['nama_paket']],
                array_merge($row, ['created_at' => $now, 'updated_at' => $now])
            );
            $paketManajemenIds[] = DB::table('master_subscribe_manajemen')->where('nama_paket', $row['nama_paket'])->value('id');
        }

        // 3. Data Instansi
        $instansiRows = [
            [
                'kode_instansi' => 'RSUD-HB-01',
                'nama_instansi' => 'RSUD Harapan Bangsa',
                'alamat' => 'Jl. Kesehatan Raya No. 12, Jakarta Selatan',
                'email' => 'sekretariat@rsudharapanbangsa.go.id',
                'telepon' => '021-7891234',
                'status' => 'Y',
                'status_reg' => 'Setuju',
                'expired_date' => now()->addMonths(10)->toDateString(),
                'subscribe_id' => $paketInstansiIds[2],
            ],
            [
                'kode_instansi' => 'DINKES-NS-02',
                'nama_instansi' => 'Dinas Kesehatan Kota Nusantara',
                'alamat' => 'Jl. Merdeka Timur No. 45, Bandung',
                'email' => 'humas@dinkesnusantara.go.id',
                'telepon' => '022-4239871',
                'status' => 'Y',
                'status_reg' => 'Setuju',
                'expired_date' => now()->addMonths(7)->toDateString(),
                'subscribe_id' => $paketInstansiIds[1],
            ],
            [
                'kode_instansi' => 'UCM-EDU-03',
                'nama_instansi' => 'Universitas Cendekia Mandiri',
                'alamat' => 'Jl. Pendidikan Tinggi No. 88, Yogyakarta',
                'email' => 'perencanaan@ucm.ac.id',
                'telepon' => '0274-512340',
                'status' => 'Y',
                'status_reg' => 'Setuju',
                'expired_date' => now()->addMonths(11)->toDateString(),
                'subscribe_id' => $paketInstansiIds[2],
            ],
            [
                'kode_instansi' => 'KPS-CORP-04',
                'nama_instansi' => 'PT Karya Prima Sejahtera',
                'alamat' => 'Menara Prima Lt. 9, Surabaya',
                'email' => 'pmo@karyaprimasejahtera.co.id',
                'telepon' => '031-5342100',
                'status' => 'Y',
                'status_reg' => 'Setuju',
                'expired_date' => now()->addMonths(5)->toDateString(),
                'subscribe_id' => $paketInstansiIds[0],
            ],
            [
                'kode_instansi' => 'KMS-REG-05',
                'nama_instansi' => 'Klinik Medika Sentosa',
                'alamat' => 'Jl. Diponegoro No. 21, Semarang',
                'email' => 'admin@medikasentosa.id',
                'telepon' => '024-8411990',
                'status' => 'N',
                'status_reg' => 'Menunggu',
                'expired_date' => now()->addMonths(3)->toDateString(),
                'subscribe_id' => $paketInstansiIds[0],
            ],
        ];
        $instansiIds = [];
        $instansiUsernames = [
            'RSUD-HB-01' => 'admin_rsud',
            'DINKES-NS-02' => 'admin_dinkes',
            'UCM-EDU-03' => 'admin_ucm',
            'KPS-CORP-04' => 'admin_kps',
            'KMS-REG-05' => 'admin_kms',
        ];
        foreach ($instansiRows as $row) {
            DB::table('data_instansi')->updateOrInsert(
                ['kode_instansi' => $row['kode_instansi']],
                array_merge($row, ['created_at' => $now, 'updated_at' => $now])
            );
            $instansiId = DB::table('data_instansi')->where('kode_instansi', $row['kode_instansi'])->value('id');
            $instansiIds[] = $instansiId;

            $username = $instansiUsernames[$row['kode_instansi']] ?? ('admin_instansi_' . $instansiId);
            $existingUser = DB::table('users')
                ->where('user_type', \App\Models\DataInstansi::class)
                ->where('user_id', $instansiId)
                ->first();

            if (! $existingUser && ! DB::table('users')->where('username', $username)->exists()) {
                $newUserId = DB::table('users')->insertGetId([
                    'username' => $username,
                    'name' => 'Admin ' . $row['nama_instansi'],
                    'email' => $row['email'],
                    'password' => Hash::make('Password#123'),
                    'is_aktif' => $row['status'] === 'Y' ? 'aktif' : 'tidak',
                    'user_type' => \App\Models\DataInstansi::class,
                    'user_id' => $instansiId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                DB::table('model_has_roles')->updateOrInsert([
                    'role_id' => $roleInstansi->id,
                    'model_type' => \App\Models\User::class,
                    'model_id' => $newUserId,
                ]);
            }
        }
        $mainInstansiId = $instansiIds[0];

        // 4. Master Jabatan & Unit Kerja
        $jabatanNames = [
            'Direktur Operasional',
            'Kepala Bidang Perencanaan',
            'Kepala Unit Sistem Informasi',
            'Koordinator Penjaminan Mutu',
            'Manajer Pengembangan SDM',
            'Analis Keuangan & Anggaran',
        ];
        foreach ($jabatanNames as $idx => $nama) {
            DB::table('master_jabatan_pegawai')->updateOrInsert(
                ['nama' => $nama, 'instansi_id' => $instansiIds[$idx % 3]],
                ['status' => 'Y', 'created_at' => $now, 'updated_at' => $now]
            );
        }

        $unitNames = [
            ['nama' => 'Unit Sistem Informasi & TI', 'instansi_id' => $instansiIds[0]],
            ['nama' => 'Unit Penjaminan Mutu', 'instansi_id' => $instansiIds[0]],
            ['nama' => 'Unit Pengembangan SDM', 'instansi_id' => $instansiIds[0]],
            ['nama' => 'Bagian Keuangan & Anggaran', 'instansi_id' => $instansiIds[0]],
            ['nama' => 'Bidang Pelayanan Kesehatan', 'instansi_id' => $instansiIds[1]],
            ['nama' => 'Biro Perencanaan & Akreditasi', 'instansi_id' => $instansiIds[2]],
        ];
        $unitIds = [];
        foreach ($unitNames as $u) {
            DB::table('master_unit_kerja')->updateOrInsert(
                ['nama' => $u['nama'], 'instansi_id' => $u['instansi_id']],
                ['status' => 'Y', 'created_at' => $now, 'updated_at' => $now]
            );
            $unitIds[] = DB::table('master_unit_kerja')->where('nama', $u['nama'])->value('id');
        }

        // 5. Data Manajemen / SDM + User Accounts
        $manajemenRows = [
            ['noreg' => 'SDM-2026-001', 'nama_lengkap' => 'dr. Hendra Wijaya', 'gelar_depan' => 'dr.', 'gelar_belakang' => 'MARS', 'kelamin' => 'L', 'jabatan' => 'Direktur Operasional', 'unit_kerja_id' => $unitIds[0], 'instansi_id' => $instansiIds[0], 'no_hp' => '081210001001'],
            ['noreg' => 'SDM-2026-002', 'nama_lengkap' => 'Rina Kusumawati', 'gelar_depan' => null, 'gelar_belakang' => 'S.Kom., M.T.', 'kelamin' => 'P', 'jabatan' => 'Kepala Unit Sistem Informasi', 'unit_kerja_id' => $unitIds[0], 'instansi_id' => $instansiIds[0], 'no_hp' => '081210001002'],
            ['noreg' => 'SDM-2026-003', 'nama_lengkap' => 'Budi Santoso', 'gelar_depan' => null, 'gelar_belakang' => 'S.E., M.M.', 'kelamin' => 'L', 'jabatan' => 'Analis Keuangan & Anggaran', 'unit_kerja_id' => $unitIds[3], 'instansi_id' => $instansiIds[0], 'no_hp' => '081210001003'],
            ['noreg' => 'SDM-2026-004', 'nama_lengkap' => 'Siti Nurhaliza', 'gelar_depan' => null, 'gelar_belakang' => 'S.KM., M.Kes.', 'kelamin' => 'P', 'jabatan' => 'Koordinator Penjaminan Mutu', 'unit_kerja_id' => $unitIds[1], 'instansi_id' => $instansiIds[0], 'no_hp' => '081210001004'],
            ['noreg' => 'SDM-2026-005', 'nama_lengkap' => 'Agus Pratama', 'gelar_depan' => null, 'gelar_belakang' => 'S.Psi., M.H.', 'kelamin' => 'L', 'jabatan' => 'Manajer Pengembangan SDM', 'unit_kerja_id' => $unitIds[2], 'instansi_id' => $instansiIds[0], 'no_hp' => '081210001005'],
            ['noreg' => 'SDM-2026-006', 'nama_lengkap' => 'Dewi Kartika', 'gelar_depan' => 'Dr.', 'gelar_belakang' => 'M.P.H.', 'kelamin' => 'P', 'jabatan' => 'Kepala Bidang Perencanaan', 'unit_kerja_id' => $unitIds[4], 'instansi_id' => $instansiIds[1], 'no_hp' => '081210001006'],
            ['noreg' => 'SDM-2026-007', 'nama_lengkap' => 'Fajar Nugroho', 'gelar_depan' => null, 'gelar_belakang' => 'M.Pd.', 'kelamin' => 'L', 'jabatan' => 'Kepala Bidang Perencanaan', 'unit_kerja_id' => $unitIds[5], 'instansi_id' => $instansiIds[2], 'no_hp' => '081210001007'],
            ['noreg' => 'SDM-2026-008', 'nama_lengkap' => 'Nadia Permatasari', 'gelar_depan' => null, 'gelar_belakang' => 'S.T., MBA', 'kelamin' => 'P', 'jabatan' => 'Direktur Operasional', 'unit_kerja_id' => $unitIds[0], 'instansi_id' => $instansiIds[3], 'no_hp' => '081210001008'],
        ];
        $manajemenIds = [];
        foreach ($manajemenRows as $idx => $m) {
            DB::table('data_manajemen')->updateOrInsert(
                ['noreg' => $m['noreg']],
                array_merge($m, [
                    'subscribe_id' => $paketManajemenIds[$idx % 3],
                    'expired_date' => now()->addMonths(9)->toDateString(),
                    'status' => 'Y',
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );
            $mid = DB::table('data_manajemen')->where('noreg', $m['noreg'])->value('id');
            $manajemenIds[] = $mid;

            // Buat user login contoh untuk 3 SDM pertama
            if ($idx < 3) {
                $uname = Str::slug(explode(' ', trim(str_replace('dr.', '', $m['nama_lengkap'])))[0]) . ($idx + 1);
                DB::table('users')->updateOrInsert(
                    ['username' => $uname],
                    [
                        'name' => $m['nama_lengkap'],
                        'email' => $uname . '@targetku.id',
                        'password' => Hash::make('password123'),
                        'is_aktif' => 'aktif',
                        'user_type' => \App\Models\DataManajemen::class,
                        'user_id' => $mid,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
                $uid = DB::table('users')->where('username', $uname)->value('id');
                $userModel = \App\Models\User::find($uid);
                if ($userModel && ! $userModel->hasRole($roleManajemen->name)) {
                    $userModel->assignRole($idx === 0 ? $roleInstansi : $roleManajemen);
                }
            }
        }

        // 6. E-Dokumen
        $edokRows = [
            ['nama' => 'Pedoman Rencana Strategis (Renstra) 2026–2030', 'instansi_id' => $instansiIds[0], 'nama_dokumen' => 'Pedoman-Renstra-2026.pdf', 'type_dokumen' => 'pdf', 'ukuran_dokumen' => '2458000'],
            ['nama' => 'SOP Monitoring & Evaluasi Program Kerja', 'instansi_id' => $instansiIds[0], 'nama_dokumen' => 'SOP-Monev-Proker.pdf', 'type_dokumen' => 'pdf', 'ukuran_dokumen' => '1124500'],
            ['nama' => 'Juknis Pengelolaan & Realisasi Anggaran Unit', 'instansi_id' => $instansiIds[1], 'nama_dokumen' => 'Juknis-Anggaran-2026.pdf', 'type_dokumen' => 'pdf', 'ukuran_dokumen' => '1843200'],
            ['nama' => 'Panduan Penilaian Indikator Kinerja Utama (KPI)', 'instansi_id' => $instansiIds[2], 'nama_dokumen' => 'Panduan-KPI-Tahunan.docx', 'type_dokumen' => 'docx', 'ukuran_dokumen' => '864200'],
        ];
        foreach ($edokRows as $doc) {
            DB::table('e_dokumen')->updateOrInsert(
                ['nama' => $doc['nama']],
                array_merge($doc, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        // 7. Forum & Komentar
        $forumRows = [
            [
                'instansi_id' => $instansiIds[0],
                'judul' => 'Sinkronisasi Target KPI Triwulan II & Realisasi Anggaran',
                'isi' => 'Mohon seluruh kepala unit menyampaikan pembaruan progres pekerjaan serta kendala serapan anggaran untuk bahan rapat evaluasi akhir triwulan.',
                'user_id' => $superAdminId,
            ],
            [
                'instansi_id' => $instansiIds[0],
                'judul' => 'Jadwal Migrasi Sistem Rekam Medis Elektronik v2',
                'isi' => 'Tim TI akan melakukan migrasi bertahap mulai pekan depan. Silakan koordinasikan jadwal pelatihan staf di masing-masing poliklinik.',
                'user_id' => $superAdminId,
            ],
            [
                'instansi_id' => $instansiIds[1],
                'judul' => 'Persiapan Audit Mutu Internal & Kelengkapan Bukti Dukung',
                'isi' => 'Pastikan seluruh dokumen bukti pelaksanaan pekerjaan telah diunggah di tab Dokumen Program Kerja paling lambat hari Jumat.',
                'user_id' => $superAdminId,
            ],
            [
                'instansi_id' => $instansiIds[2],
                'judul' => 'Usulan Program Pelatihan Kompetensi Kepemimpinan Unit',
                'isi' => 'Silakan usulkan topik pelatihan prioritas untuk staf struktural dan fungsional pada semester berjalan.',
                'user_id' => $superAdminId,
            ],
        ];
        $forumIds = [];
        foreach ($forumRows as $f) {
            DB::table('forum')->updateOrInsert(
                ['judul' => $f['judul']],
                array_merge($f, ['created_at' => $now, 'updated_at' => $now])
            );
            $forumIds[] = DB::table('forum')->where('judul', $f['judul'])->value('id');
        }

        $komentarRows = [
            ['forum_id' => $forumIds[0], 'user_id' => $superAdminId, 'komentar' => 'Unit Sistem Informasi sudah mencapai progres 82% dan dokumen pendukung telah diunggah lengkap.', 'status' => 'tampil'],
            ['forum_id' => $forumIds[0], 'user_id' => $superAdminId, 'komentar' => 'Terima kasih infonya, untuk Bagian Keuangan mohon update rekap SPJ sebelum rapat hari Kamis.', 'status' => 'tampil'],
            ['forum_id' => $forumIds[1], 'user_id' => $superAdminId, 'komentar' => 'Jadwal pelatihan gelombang pertama sudah disepakati untuk hari Selasa pukul 09.00 WIB.', 'status' => 'tampil'],
            ['forum_id' => $forumIds[2], 'user_id' => $superAdminId, 'komentar' => 'Seluruh checklist dokumen mutu sudah diverifikasi oleh koordinator.', 'status' => 'tampil'],
        ];
        foreach ($komentarRows as $k) {
            DB::table('forum_komentar')->updateOrInsert(
                ['forum_id' => $k['forum_id'], 'komentar' => $k['komentar']],
                array_merge($k, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        // 8. Master Area Kinerja Utama & Nama KPI
        $areaData = [
            'Transformasi Digital Layanan' => [
                'Persentase Digitalisasi Layanan Administrasi',
                'Tingkat Ketersediaan (Uptime) Sistem Informasi',
            ],
            'Peningkatan Mutu & Kompetensi SDM' => [
                'Persentase SDM Mengikuti Pelatihan Tersertifikasi',
                'Indeks Kedisiplinan & Kepatuhan SOP Unit',
            ],
            'Tata Kelola & Efisiensi Anggaran' => [
                'Tingkat Serapan Anggaran Sesuai Rencana',
                'Ketepatan Waktu Pelaporan Keuangan Bulanan',
            ],
            'Kepuasan & Mutu Layanan Publik' => [
                'Indeks Kepuasan Masyarakat / Pengguna Layanan',
                'Kecepatan Penyelesaian Pengaduan Layanan',
            ],
        ];
        $areaIds = [];
        $namaKpiIds = [];
        foreach ($areaData as $areaName => $kpiNames) {
            DB::table('master_area_kinerja_utama')->updateOrInsert(
                ['nama' => $areaName, 'tahun' => $year, 'instansi_id' => $mainInstansiId],
                ['jenis_data' => 'main', 'created_at' => $now, 'updated_at' => $now]
            );
            $aid = DB::table('master_area_kinerja_utama')->where('nama', $areaName)->where('tahun', $year)->value('id');
            $areaIds[$areaName] = $aid;

            foreach ($kpiNames as $kn) {
                DB::table('master_nama_kpi')->updateOrInsert(
                    ['area_kinerja_utama_id' => $aid, 'nama' => $kn],
                    ['created_at' => $now, 'updated_at' => $now]
                );
                $namaKpiIds[$kn] = DB::table('master_nama_kpi')->where('area_kinerja_utama_id', $aid)->where('nama', $kn)->value('id');
            }
        }

        // 9. Data KPI
        $kpiRows = [
            ['instansi_id' => $instansiIds[0], 'area_kinerja' => $areaIds['Transformasi Digital Layanan'], 'nama' => $namaKpiIds['Persentase Digitalisasi Layanan Administrasi'], 'target' => '90', 'tahun' => $year, 'bobot' => 25, 'pembanding_id' => 1, 'unit_pengukuran_id' => 1, 'realisasi' => '82', 'skor_akhir' => 23],
            ['instansi_id' => $instansiIds[0], 'area_kinerja' => $areaIds['Transformasi Digital Layanan'], 'nama' => $namaKpiIds['Tingkat Ketersediaan (Uptime) Sistem Informasi'], 'target' => '99', 'tahun' => $year, 'bobot' => 15, 'pembanding_id' => 1, 'unit_pengukuran_id' => 1, 'realisasi' => '99', 'skor_akhir' => 15],
            ['instansi_id' => $instansiIds[0], 'area_kinerja' => $areaIds['Peningkatan Mutu & Kompetensi SDM'], 'nama' => $namaKpiIds['Persentase SDM Mengikuti Pelatihan Tersertifikasi'], 'target' => '85', 'tahun' => $year, 'bobot' => 20, 'pembanding_id' => 1, 'unit_pengukuran_id' => 1, 'realisasi' => '88', 'skor_akhir' => 20],
            ['instansi_id' => $instansiIds[0], 'area_kinerja' => $areaIds['Tata Kelola & Efisiensi Anggaran'], 'nama' => $namaKpiIds['Tingkat Serapan Anggaran Sesuai Rencana'], 'target' => '95', 'tahun' => $year, 'bobot' => 20, 'pembanding_id' => 1, 'unit_pengukuran_id' => 1, 'realisasi' => '76', 'skor_akhir' => 16],
            ['instansi_id' => $instansiIds[1], 'area_kinerja' => $areaIds['Kepuasan & Mutu Layanan Publik'], 'nama' => $namaKpiIds['Indeks Kepuasan Masyarakat / Pengguna Layanan'], 'target' => '88', 'tahun' => $year, 'bobot' => 20, 'pembanding_id' => 1, 'unit_pengukuran_id' => 1, 'realisasi' => '91', 'skor_akhir' => 20],
        ];
        $kpiIds = [];
        foreach ($kpiRows as $k) {
            DB::table('data_kpi')->updateOrInsert(
                ['instansi_id' => $k['instansi_id'], 'nama' => $k['nama'], 'tahun' => $k['tahun']],
                array_merge($k, ['created_at' => $now, 'updated_at' => $now])
            );
            $kpiIds[] = DB::table('data_kpi')->where('instansi_id', $k['instansi_id'])->where('nama', $k['nama'])->where('tahun', $k['tahun'])->value('id');
        }

        // 10. Master Jenis Pekerjaan, Prioritas, & Kategori Proker
        $jenisList = ['Pengembangan Sistem', 'Pelatihan & Workshop', 'Audit & Evaluasi', 'Pengadaan & Infrastruktur', 'Administrasi & Pelaporan'];
        $jenisIds = [];
        foreach ($jenisList as $j) {
            DB::table('master_jenis_pekerjaan')->updateOrInsert(
                ['nama' => $j],
                ['created_at' => $now, 'updated_at' => $now]
            );
            $jenisIds[] = DB::table('master_jenis_pekerjaan')->where('nama', $j)->value('id');
        }

        $prioritasList = [
            ['nama' => 'Urgent', 'warna' => '#C83232'],
            ['nama' => 'Tinggi', 'warna' => '#D97706'],
            ['nama' => 'Sedang', 'warna' => '#283860'],
            ['nama' => 'Rendah', 'warna' => '#64748B'],
        ];
        $prioritasIds = [];
        foreach ($prioritasList as $p) {
            DB::table('master_prioritas')->updateOrInsert(
                ['nama' => $p['nama'], 'instansi_id' => $mainInstansiId],
                ['warna' => $p['warna'], 'created_at' => $now, 'updated_at' => $now]
            );
            $prioritasIds[] = DB::table('master_prioritas')->where('nama', $p['nama'])->value('id');
        }

        $kategoriList = ['Program Strategis', 'Program Operasional', 'Inovasi Layanan', 'Kepatuhan & Mutu'];
        $kategoriIds = [];
        foreach ($kategoriList as $kat) {
            DB::table('master_kategori_program_kerja')->updateOrInsert(
                ['nama' => $kat, 'instansi_id' => $mainInstansiId],
                ['created_at' => $now, 'updated_at' => $now]
            );
            $kategoriIds[] = DB::table('master_kategori_program_kerja')->where('nama', $kat)->value('id');
        }

        // 11. Program Kerja + Biaya + Relasi KPI, Unit Kerja, User + Pekerjaan + Dokumen
        $prokerRows = [
            [
                'instansi_id' => $instansiIds[0],
                'nama_program_kerja' => 'Digitalisasi Rekam Medis & Antrean Terpadu',
                'deskripsi' => 'Modernisasi sistem antrean online, rekam medis elektronik, dan integrasi pelaporan layanan harian antar unit.',
                'mulai_program_kerja' => "{$year}-01-15 08:00:00",
                'batas_waktu' => now()->addDays(45)->format('Y-m-d 17:00:00'),
                'kategori_id' => $kategoriIds[0],
                'status_program_kerja' => 'aktif',
                'status_pengerjaan' => 'berjalan',
                'leader_id' => $manajemenIds[1],
                'biaya' => 245000000,
                'kpi_idx' => 0,
                'unit_idx' => 0,
            ],
            [
                'instansi_id' => $instansiIds[0],
                'nama_program_kerja' => 'Peningkatan Kompetensi & Sertifikasi SDM Kesehatan',
                'deskripsi' => 'Program pelatihan terstruktur, sertifikasi kompetensi teknis, dan evaluasi pasca-pelatihan seluruh unit layanan.',
                'mulai_program_kerja' => "{$year}-02-10 08:00:00",
                'batas_waktu' => "{$year}-08-30 17:00:00",
                'kategori_id' => $kategoriIds[1],
                'status_program_kerja' => 'aktif',
                'status_pengerjaan' => 'selesai',
                'leader_id' => $manajemenIds[4],
                'biaya' => 135000000,
                'kpi_idx' => 2,
                'unit_idx' => 2,
            ],
            [
                'instansi_id' => $instansiIds[0],
                'nama_program_kerja' => 'Audit Mutu Internal & Akreditasi Paripurna',
                'deskripsi' => 'Asesmen kepatuhan standar operasional, pemenuhan dokumen akreditasi, dan tindak lanjut temuan audit.',
                'mulai_program_kerja' => "{$year}-03-05 08:00:00",
                'batas_waktu' => now()->addDays(30)->format('Y-m-d 17:00:00'),
                'kategori_id' => $kategoriIds[3],
                'status_program_kerja' => 'aktif',
                'status_pengerjaan' => 'berjalan',
                'leader_id' => $manajemenIds[3],
                'biaya' => 95000000,
                'kpi_idx' => 1,
                'unit_idx' => 1,
            ],
            [
                'instansi_id' => $instansiIds[0],
                'nama_program_kerja' => 'Optimalisasi E-Budgeting & Pengendalian Realisasi',
                'deskripsi' => 'Integrasi rencana kerja anggaran dengan realisasi per pekerjaan untuk mempercepat pelaporan keuangan bulanan.',
                'mulai_program_kerja' => "{$year}-04-01 08:00:00",
                'batas_waktu' => now()->addDays(60)->format('Y-m-d 17:00:00'),
                'kategori_id' => $kategoriIds[0],
                'status_program_kerja' => 'aktif',
                'status_pengerjaan' => 'berjalan',
                'leader_id' => $manajemenIds[2],
                'biaya' => 160000000,
                'kpi_idx' => 3,
                'unit_idx' => 3,
            ],
            [
                'instansi_id' => $instansiIds[1],
                'nama_program_kerja' => 'Survei Indeks Kepuasan & Kanal Pengaduan Cepat',
                'deskripsi' => 'Implementasi survei kepuasan real-time berbasis QR serta pusat tindak lanjut pengaduan masyarakat.',
                'mulai_program_kerja' => "{$year}-05-12 08:00:00",
                'batas_waktu' => "{$year}-10-15 17:00:00",
                'kategori_id' => $kategoriIds[2],
                'status_program_kerja' => 'aktif',
                'status_pengerjaan' => 'selesai',
                'leader_id' => $manajemenIds[5],
                'biaya' => 78000000,
                'kpi_idx' => 4,
                'unit_idx' => 4,
            ],
            [
                'instansi_id' => $instansiIds[2],
                'nama_program_kerja' => 'Pengembangan Portal Penjaminan Mutu Akademik',
                'deskripsi' => 'Penyusunan dashboard indikator mutu fakultas, repositori borang akreditasi, dan monitoring capaian dosen.',
                'mulai_program_kerja' => "{$year}-06-18 08:00:00",
                'batas_waktu' => now()->addDays(20)->format('Y-m-d 17:00:00'),
                'kategori_id' => $kategoriIds[2],
                'status_program_kerja' => 'aktif',
                'status_pengerjaan' => 'pending',
                'leader_id' => $manajemenIds[6],
                'biaya' => 115000000,
                'kpi_idx' => 0,
                'unit_idx' => 5,
            ],
            [
                'instansi_id' => $instansiIds[3],
                'nama_program_kerja' => 'Standardisasi Pelaporan Kinerja Proyek Cabang',
                'deskripsi' => 'Penyeragaman format pelaporan monev bulanan untuk seluruh cabang operasional regional.',
                'mulai_program_kerja' => "{$year}-07-08 08:00:00",
                'batas_waktu' => now()->addDays(50)->format('Y-m-d 17:00:00'),
                'kategori_id' => $kategoriIds[1],
                'status_program_kerja' => 'aktif',
                'status_pengerjaan' => 'berjalan',
                'leader_id' => $manajemenIds[7],
                'biaya' => 88000000,
                'kpi_idx' => 3,
                'unit_idx' => 0,
            ],
            [
                'instansi_id' => $instansiIds[0],
                'nama_program_kerja' => 'Arsipisasi Dokumen Manual Periode Lama',
                'deskripsi' => 'Program transisi pengarsipan berkas fisik lama sebelum digitalisasi penuh (ditangguhkan sementara).',
                'mulai_program_kerja' => "{$year}-09-01 08:00:00",
                'batas_waktu' => "{$year}-12-15 17:00:00",
                'kategori_id' => $kategoriIds[1],
                'status_program_kerja' => 'tidak',
                'status_pengerjaan' => 'pending',
                'leader_id' => $manajemenIds[0],
                'biaya' => 35000000,
                'kpi_idx' => 1,
                'unit_idx' => 1,
            ],
        ];

        $prokerIds = [];
        foreach ($prokerRows as $idx => $pr) {
            $biayaVal = $pr['biaya'];
            $kpiIdx = $pr['kpi_idx'];
            $unitIdx = $pr['unit_idx'];
            unset($pr['biaya'], $pr['kpi_idx'], $pr['unit_idx']);

            DB::table('program_kerja_data')->updateOrInsert(
                ['nama_program_kerja' => $pr['nama_program_kerja']],
                array_merge($pr, ['created_at' => $now, 'updated_at' => $now])
            );
            $pid = DB::table('program_kerja_data')->where('nama_program_kerja', $pr['nama_program_kerja'])->value('id');
            $prokerIds[] = $pid;

            DB::table('program_kerja_biaya')->updateOrInsert(
                ['program_kerja_id' => $pid],
                [
                    'total_biaya' => $biayaVal,
                    'catatan' => 'Alokasi pagu tahun anggaran ' . $year,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            // Pivot KPI
            if (isset($kpiIds[$kpiIdx])) {
                DB::table('data_kpi_program_kerja')->updateOrInsert([
                    'kpi_id' => $kpiIds[$kpiIdx],
                    'program_kerja_id' => $pid,
                ]);
            }

            // Pivot Unit Kerja
            if (isset($unitIds[$unitIdx])) {
                DB::table('program_kerja_unit_kerja')->updateOrInsert(
                    ['program_kerja_id' => $pid, 'unit_kerja_id' => $unitIds[$unitIdx]],
                    ['created_at' => $now, 'updated_at' => $now]
                );
            }

            // Pivot User Manajemen (leader + 2 anggota)
            foreach ([$pr['leader_id'], $manajemenIds[0], $manajemenIds[($idx + 2) % count($manajemenIds)]] as $mid) {
                DB::table('program_kerja_user')->updateOrInsert(
                    ['program_kerja_id' => $pid, 'manajemen_id' => $mid],
                    ['created_at' => $now, 'updated_at' => $now]
                );
            }
        }

        // 12. Pekerjaan Program Kerja + Dokumen Pendukung
        $pekerjaanRows = [
            // Proker 1 (Digitalisasi Rekam Medis)
            ['proker' => 0, 'judul' => 'Analisis Kebutuhan & Arsitektur Database RME', 'status' => 'done', 'anggaran' => 45000000, 'biaya' => 42500000, 'days' => -20, 'leader' => 1, 'prioritas' => 1, 'jenis' => 0, 'validasi' => 'Y', 'kpi' => 0],
            ['proker' => 0, 'judul' => 'Pengembangan Modul Pendaftaran & Antrean Online', 'status' => 'done', 'anggaran' => 75000000, 'biaya' => 71000000, 'days' => -5, 'leader' => 1, 'prioritas' => 0, 'jenis' => 0, 'validasi' => 'Y', 'kpi' => 0],
            ['proker' => 0, 'judul' => 'Integrasi API SatuSehat & Pengujian Beban', 'status' => 'doing', 'anggaran' => 65000000, 'biaya' => 38000000, 'days' => 14, 'leader' => 1, 'prioritas' => 0, 'jenis' => 0, 'validasi' => 'N', 'kpi' => 0],
            ['proker' => 0, 'judul' => 'Bimbingan Teknis Operator Poliklinik & Go-Live', 'status' => 'todo', 'anggaran' => 60000000, 'biaya' => 0, 'days' => 35, 'leader' => 4, 'prioritas' => 1, 'jenis' => 1, 'validasi' => 'N', 'kpi' => 0],

            // Proker 2 (Sertifikasi SDM — Selesai)
            ['proker' => 1, 'judul' => 'Pemetaan Kompetensi & Kurikulum Pelatihan', 'status' => 'done', 'anggaran' => 35000000, 'biaya' => 33200000, 'days' => -60, 'leader' => 4, 'prioritas' => 2, 'jenis' => 1, 'validasi' => 'Y', 'kpi' => 2],
            ['proker' => 1, 'judul' => 'Pelaksanaan Workshop Gelombang I & II', 'status' => 'done', 'anggaran' => 70000000, 'biaya' => 68500000, 'days' => -30, 'leader' => 4, 'prioritas' => 1, 'jenis' => 1, 'validasi' => 'Y', 'kpi' => 2],
            ['proker' => 1, 'judul' => 'Uji Sertifikasi & Pelaporan Hasil Evaluasi', 'status' => 'done', 'anggaran' => 30000000, 'biaya' => 27900000, 'days' => -10, 'leader' => 0, 'prioritas' => 2, 'jenis' => 2, 'validasi' => 'Y', 'kpi' => 2],

            // Proker 3 (Audit Mutu Internal)
            ['proker' => 2, 'judul' => 'Penyusunan Instrumen Audit & Jadwal Unit', 'status' => 'done', 'anggaran' => 25000000, 'biaya' => 22000000, 'days' => -15, 'leader' => 3, 'prioritas' => 1, 'jenis' => 2, 'validasi' => 'Y', 'kpi' => 1],
            ['proker' => 2, 'judul' => 'Pelaksanaan Visitasi & Verifikasi Bukti Dukung', 'status' => 'doing', 'anggaran' => 45000000, 'biaya' => 29500000, 'days' => 10, 'leader' => 3, 'prioritas' => 0, 'jenis' => 2, 'validasi' => 'N', 'kpi' => 1],
            ['proker' => 2, 'judul' => 'Penyusunan Laporan Temuan & Rencana Perbaikan', 'status' => 'pending', 'anggaran' => 25000000, 'biaya' => 5000000, 'days' => 25, 'leader' => 0, 'prioritas' => 2, 'jenis' => 4, 'validasi' => 'N', 'kpi' => 1],

            // Proker 4 (E-Budgeting)
            ['proker' => 3, 'judul' => 'Harmonisasi Kode Akun & Struktur Pagu Unit', 'status' => 'done', 'anggaran' => 50000000, 'biaya' => 46000000, 'days' => -12, 'leader' => 2, 'prioritas' => 1, 'jenis' => 4, 'validasi' => 'Y', 'kpi' => 3],
            ['proker' => 3, 'judul' => 'Implementasi Dashboard Realisasi Anggaran Real-Time', 'status' => 'doing', 'anggaran' => 75000000, 'biaya' => 41000000, 'days' => 18, 'leader' => 2, 'prioritas' => 0, 'jenis' => 0, 'validasi' => 'N', 'kpi' => 3],

            // Proker 5 (Survei IKM — Selesai)
            ['proker' => 4, 'judul' => 'Peluncuran Kuesioner QR & Rekapitulasi Triwulan', 'status' => 'done', 'anggaran' => 48000000, 'biaya' => 44800000, 'days' => -18, 'leader' => 5, 'prioritas' => 1, 'jenis' => 2, 'validasi' => 'Y', 'kpi' => 4],
            ['proker' => 4, 'judul' => 'Publikasi Laporan Indeks Kepuasan Layanan', 'status' => 'done', 'anggaran' => 30000000, 'biaya' => 26400000, 'days' => -7, 'leader' => 5, 'prioritas' => 2, 'jenis' => 4, 'validasi' => 'Y', 'kpi' => 4],

            // Proker 6 & 7
            ['proker' => 5, 'judul' => 'Desain Borang Evaluasi Mutu Program Studi', 'status' => 'pending', 'anggaran' => 55000000, 'biaya' => 18000000, 'days' => 15, 'leader' => 6, 'prioritas' => 1, 'jenis' => 0, 'validasi' => 'N', 'kpi' => 0],
            ['proker' => 6, 'judul' => 'Sosialisasi Template Laporan Monev Cabang', 'status' => 'doing', 'anggaran' => 42000000, 'biaya' => 24000000, 'days' => 22, 'leader' => 7, 'prioritas' => 2, 'jenis' => 1, 'validasi' => 'N', 'kpi' => 3],
        ];

        $pekerjaanIds = [];
        foreach ($pekerjaanRows as $t) {
            $prokerId = $prokerIds[$t['proker']];
            DB::table('program_kerja_pekerjaan')->updateOrInsert(
                ['program_kerja_id' => $prokerId, 'judul' => $t['judul']],
                [
                    'batas_waktu' => now()->addDays($t['days'])->format('Y-m-d 17:00:00'),
                    'catatan' => 'Pelaksanaan sesuai rencana kerja tahun ' . $year,
                    'prioritas_id' => $prioritasIds[$t['prioritas']],
                    'jenis_pekerjaan_id' => $jenisIds[$t['jenis']],
                    'anggaran' => $t['anggaran'],
                    'biaya' => $t['biaya'],
                    'status_pekerjaan' => $t['status'],
                    'leader_id' => $manajemenIds[$t['leader']],
                    'status_validasi' => $t['validasi'],
                    'validator_id' => $t['validasi'] === 'Y' ? $superAdminId : null,
                    'waktu_validasi' => $t['validasi'] === 'Y' ? $now : null,
                    'kpi_id' => $kpiIds[$t['kpi']],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
            $pekerjaanIds[] = DB::table('program_kerja_pekerjaan')->where('program_kerja_id', $prokerId)->where('judul', $t['judul'])->value('id');
        }

        // Dokumen pendukung pada 4 pekerjaan pertama
        $dokPekerjaan = [
            ['pekerjaan_id' => $pekerjaanIds[0], 'nama_dokumen' => 'BRD-Arsitektur-RME-2026.pdf', 'type_dokumen' => 'pdf', 'ukuran_dokumen' => '1542000'],
            ['pekerjaan_id' => $pekerjaanIds[1], 'nama_dokumen' => 'Berita-Acara-UAT-Antrean.pdf', 'type_dokumen' => 'pdf', 'ukuran_dokumen' => '980400'],
            ['pekerjaan_id' => $pekerjaanIds[4], 'nama_dokumen' => 'Silabus-Pelatihan-SDM.docx', 'type_dokumen' => 'docx', 'ukuran_dokumen' => '645000'],
            ['pekerjaan_id' => $pekerjaanIds[7], 'nama_dokumen' => 'Checklist-Audit-Mutu.xlsx', 'type_dokumen' => 'xlsx', 'ukuran_dokumen' => '412000'],
        ];
        foreach ($dokPekerjaan as $dp) {
            DB::table('program_kerja_pekerjaan_dokumen')->updateOrInsert(
                ['pekerjaan_id' => $dp['pekerjaan_id'], 'nama_dokumen' => $dp['nama_dokumen']],
                array_merge($dp, ['created_at' => $now, 'updated_at' => $now])
            );
            $storagePath = 'private/programKerja/dokumen/' . $dp['pekerjaan_id'] . '/' . $dp['nama_dokumen'];
            if (! \Illuminate\Support\Facades\Storage::exists($storagePath)) {
                \Illuminate\Support\Facades\Storage::put($storagePath, "Dokumen contoh TargetKu v2: {$dp['nama_dokumen']}\n");
            }
        }

        // Anggota pekerjaan (dummy tim per pekerjaan)
        $anggotaNames = [
            'Budi Santoso',
            'Siti Rahmawati',
            'Fajar Nugroho',
            'Dewi Lestari',
            'Hendra Wijaya',
            'Nadia Putri',
        ];
        $anggotaIds = [];
        foreach ($anggotaNames as $nama) {
            DB::table('anggota')->updateOrInsert(
                ['nama_anggota' => $nama, 'instansi_id' => $instansiIds[0]],
                ['created_at' => $now, 'updated_at' => $now]
            );
            $anggotaIds[] = DB::table('anggota')
                ->where('nama_anggota', $nama)
                ->where('instansi_id', $instansiIds[0])
                ->value('id');
        }
        $anggotaAssignments = [
            0 => [0, 1, 2],
            1 => [0, 3],
            2 => [1, 2, 4],
            3 => [3, 5],
            4 => [1, 4],
            5 => [2, 5],
        ];
        foreach ($anggotaAssignments as $pIdx => $memberIndices) {
            if (! isset($pekerjaanIds[$pIdx])) {
                continue;
            }
            foreach ($memberIndices as $mIdx) {
                DB::table('program_kerja_pekerjaan_anggota')->updateOrInsert(
                    ['pekerjaan_id' => $pekerjaanIds[$pIdx], 'anggota_id' => $anggotaIds[$mIdx]],
                    ['created_at' => $now, 'updated_at' => $now]
                );
            }
        }

        // 13. Setting: Pesan Sistem & Term
        $pesanRows = [
            ['nama_parameter' => 'pengumuman_singkat', 'kategori_parameter' => 'pesan_sistem', 'isi' => 'Selamat datang di TargetKu v2. Pastikan progres pekerjaan dan realisasi anggaran diperbarui setiap pekan.'],
            ['nama_parameter' => 'pesan_user_nonaktif', 'kategori_parameter' => 'pesan_sistem', 'isi' => 'Akun Anda sedang nonaktif atau masa berlaku langganan telah berakhir. Silakan hubungi administrator instansi.'],
        ];
        foreach ($pesanRows as $ps) {
            DB::table('sistem_parameter')->updateOrInsert(
                ['nama_parameter' => $ps['nama_parameter']],
                array_merge($ps, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        $termRows = [
            [
                'nama_term' => 'Kebijakan Privasi Platform',
                'slug' => 'kebijakan-privasi-platform',
                'isi' => '<p>TargetKu berkomitmen melindungi kerahasiaan data instansi, personel manajemen, KPI, dan laporan anggaran sesuai regulasi perlindungan data yang berlaku.</p>',
            ],
            [
                'nama_term' => 'Syarat dan Ketentuan Pengguna',
                'slug' => 'syarat-dan-ketentuan-pengguna',
                'isi' => '<p>Setiap pengguna wajib menjaga kerahasiaan kredensial login serta menggunakan platform untuk keperluan monitoring dan evaluasi program kerja instansi.</p>',
            ],
            [
                'nama_term' => 'Lisensi Dan Hak Akses',
                'slug' => 'lisensi-dan-hak-akses',
                'isi' => '<p>Hak akses diberikan berdasarkan peran (Role & Permission) yang ditetapkan administrator instansi selama masa aktif paket langganan.</p>',
            ],
        ];
        foreach ($termRows as $tr) {
            DB::table('term')->updateOrInsert(
                ['slug' => $tr['slug']],
                array_merge($tr, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        // 14. Promosi Produk, Premium Bonus, & Panduan Sistem
        $promosiRows = [
            ['judul' => 'Program Pendampingan Penyusunan Renstra & KPI 2026', 'deskripsi' => 'Konsultasi intensif bersama tim ahli Jaya Institute Indonesia untuk menyusun peta strategi, cascading KPI, dan indikator kinerja unit kerja.'],
            ['judul' => 'Workshop In-House Manajemen Proyek & Pengendalian Anggaran', 'deskripsi' => 'Pelatihan praktis 2 hari bagi pimpinan unit kerja dan PMO dalam mengoptimalkan serapan anggaran dan pencapaian target tahunan.'],
            ['judul' => 'Paket Upgrade Enterprise Multi-Unit Instansi', 'deskripsi' => 'Dapatkan dukungan prioritas, pelatihan onboarding tim, serta integrasi pelaporan eksekutif untuk seluruh cabang instansi Anda.'],
        ];
        foreach ($promosiRows as $pm) {
            DB::table('promosi_produk')->updateOrInsert(
                ['judul' => $pm['judul']],
                array_merge($pm, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        $bonusRows = [
            ['judul' => 'Template Excel Cascading KPI & Balanced Scorecard', 'deskripsi' => 'Kumpulan lembar kerja siap pakai untuk menurunkan target strategis instansi menjadi indikator operasional per unit kerja.', 'unggulan' => 'ya'],
            ['judul' => 'E-Book Panduan Praktis Monitoring & Evaluasi Program Kerja', 'deskripsi' => 'Referensi ringkas penyusunan laporan monev bulanan, mitigasi keterlambatan proyek, dan review realisasi anggaran.', 'unggulan' => 'ya'],
            ['judul' => 'Checklist Persiapan Audit Mutu & Akreditasi Instansi', 'deskripsi' => 'Daftar periksa kelengkapan bukti dukung dokumen program kerja dan manajemen risiko unit.', 'unggulan' => 'tidak'],
        ];
        foreach ($bonusRows as $bn) {
            DB::table('premium_bonus')->updateOrInsert(
                ['judul' => $bn['judul']],
                array_merge($bn, ['created_at' => $now, 'updated_at' => $now])
            );
            $bid = DB::table('premium_bonus')->where('judul', $bn['judul'])->value('id');
            DB::table('premium_bonus_file')->updateOrInsert(
                ['premium_bonus_id' => $bid, 'nama_dokumen' => Str::slug($bn['judul']) . '.pdf'],
                ['type_dokumen' => 'pdf', 'ukuran_dokumen' => '1240000', 'created_at' => $now, 'updated_at' => $now]
            );
        }

        $panduanRows = [
            ['judul' => 'Panduan Cepat: Setup Instansi, Unit Kerja & Akun Manajemen', 'deskripsi' => 'Langkah awal menyiapkan profil instansi, struktur jabatan dan unit kerja, serta impor massal data manajemen menggunakan template Excel.'],
            ['judul' => 'Cara Menyusun Area Kinerja Utama & Menghubungkan KPI ke Program Kerja', 'deskripsi' => 'Penjelasan penetapan target, bobot, satuan pengukuran KPI, serta cara menautkan program kerja agar progres terhitung otomatis.'],
            ['judul' => 'Panduan Monitoring Pekerjaan, Validasi & Ekspor Laporan Excel/PDF', 'deskripsi' => 'Tata cara memecah program kerja menjadi daftar pekerjaan, mengunggah bukti dukung, melakukan validasi, dan mencetak laporan monev.'],
        ];
        foreach ($panduanRows as $pd) {
            DB::table('panduan_sistem')->updateOrInsert(
                ['judul' => $pd['judul']],
                array_merge($pd, ['created_at' => $now, 'updated_at' => $now])
            );
            $pdid = DB::table('panduan_sistem')->where('judul', $pd['judul'])->value('id');
            DB::table('panduan_sistem_file')->updateOrInsert(
                ['panduan_sistem_id' => $pdid, 'nama_dokumen' => Str::slug($pd['judul']) . '.pdf'],
                ['type_dokumen' => 'pdf', 'ukuran_dokumen' => '950000', 'created_at' => $now, 'updated_at' => $now]
            );
        }
    }
}
