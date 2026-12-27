<?php

namespace Database\Seeders\Rbac;

class InstansiPermissionSeeder extends BasePermissionSeeder
{
    public function definitions(): array
    {
        return [
            'Data Instansi' => [
                'routes' => [
                    'data-instansi.index' => 'Halaman Data Instansi',
                    'data-instansi.datatable' => 'Datatable Data Instansi',
                    'data-instansi.preview' => 'Detail Data Instansi',
                    'data-instansi.riwayat-subscribe' => 'Riwayat Subscribe Instansi',
                    'data-instansi.unduh-surat' => 'Unduh Surat Pernyataan Instansi',
                    'data-instansi.store' => 'Simpan Data Instansi',
                    'data-instansi.edit' => 'Edit Data Instansi',
                    'data-instansi.update' => 'Update Data Instansi',
                    'data-instansi.destroy' => 'Hapus Data Instansi',
                    'data-instansi.edit-akun-user' => 'Edit Akun User Instansi',
                    'data-instansi.update-akun-user' => 'Update Akun User Instansi',
                ],
                'permissions' => [
                    'Halaman Data Instansi' => [
                        'data-instansi.index',
                        'data-instansi.datatable',
                        'data-instansi.preview',
                        'data-instansi.riwayat-subscribe',
                    ],
                    'Unduh Surat Pernyataan Instansi' => ['data-instansi.unduh-surat'],
                    'Simpan Data Instansi' => ['data-instansi.store'],
                    'Edit Data Instansi' => ['data-instansi.edit', 'data-instansi.update'],
                    'Hapus Data Instansi' => ['data-instansi.destroy'],
                    'Edit Akun User Instansi' => ['data-instansi.edit-akun-user', 'data-instansi.update-akun-user'],
                ],
            ],

            'Data Manajemen' => [
                'routes' => [
                    'data-manajemen.index' => 'Halaman Data Manajemen',
                    'data-manajemen.datatable' => 'Datatable Data Manajemen',
                    'data-manajemen.preview' => 'Preview Data Manajemen',
                    'data-manajemen.store' => 'Simpan Data Manajemen',
                    'data-manajemen.edit' => 'Edit Data Manajemen',
                    'data-manajemen.update' => 'Update Data Manajemen',
                    'data-manajemen.destroy' => 'Hapus Data Manajemen',
                    'data-manajemen.import' => 'Import Data Manajemen',
                    'data-manajemen.reset' => 'Reset Akun Manajemen',
                    'data-manajemen.edit-akun-user' => 'Edit Akun User Manajemen',
                    'data-manajemen.update-akun-user' => 'Update Akun User Manajemen',
                    'data-pegawai.jabatan-list.show' => 'List Data Jabatan Pegawai',
                    'data-pegawai.unit-kerja-list.show' => 'List Data Unit Kerja',
                ],
                'permissions' => [
                    'Halaman Data Manajemen' => ['data-manajemen.index', 'data-manajemen.datatable'],
                    'Preview Data Manajemen' => ['data-manajemen.preview'],
                    'Simpan Data Manajemen' => [
                        'data-manajemen.store',
                        'data-pegawai.jabatan-list.show',
                        'data-pegawai.unit-kerja-list.show',
                    ],
                    'Edit Data Manajemen' => [
                        'data-manajemen.edit',
                        'data-manajemen.update',
                        'data-pegawai.jabatan-list.show',
                        'data-pegawai.unit-kerja-list.show',
                    ],
                    'Hapus Data Manajemen' => ['data-manajemen.destroy'],
                    'Import Data Manajemen' => ['data-manajemen.import'],
                    'Reset Akun Manajemen' => [
                        'data-manajemen.reset',
                        'data-manajemen.edit-akun-user',
                        'data-manajemen.update-akun-user',
                    ],
                ],
            ],

            'Data Karyawan' => [
                'routes' => [
                    'data-karyawan.index' => 'Halaman Data Karyawan',
                    'data-karyawan.datatable' => 'Datatable Data Karyawan',
                    'data-karyawan.store' => 'Simpan Data Karyawan',
                    'data-karyawan.edit' => 'Edit Data Karyawan',
                    'data-karyawan.update' => 'Update Data Karyawan',
                    'data-karyawan.destroy' => 'Hapus Data Karyawan',
                ],
                'permissions' => [
                    'Halaman Data Karyawan' => ['data-karyawan.index', 'data-karyawan.datatable'],
                    'Simpan Data Karyawan' => ['data-karyawan.store'],
                    'Edit Data Karyawan' => ['data-karyawan.edit', 'data-karyawan.update'],
                    'Hapus Data Karyawan' => ['data-karyawan.destroy'],
                ],
            ],

            'Setting Profil' => [
                'routes' => [
                    'setting-profil.index' => 'Halaman Setting Profil',
                    'setting-profil.update' => 'Update Setting Profil',
                    'setting-profil.upload' => 'Upload Logo Instansi / Foto Profil',
                    'setting-profil.delete' => 'Hapus Logo Instansi / Foto Profil',
                ],
                'permissions' => [
                    'Halaman Setting Profil' => ['setting-profil.index'],
                    'Simpan Setting Profil' => ['setting-profil.update'],
                    'Upload Logo Instansi / Foto Profil' => ['setting-profil.upload'],
                    'Upload Foto Profil' => ['setting-profil.delete'],
                ],
            ],

            'Forum' => [
                'routes' => [
                    'forum.index' => 'Halaman Forum',
                    'forum.datatable' => 'Datatable Forum',
                    'forum.semua-bahasan' => 'Semua Bahasan Forum',
                    'forum.show' => 'Lihat Forum',
                    'forum.store' => 'Simpan Forum',
                    'forum.edit' => 'Edit Forum',
                    'forum.update' => 'Update Forum',
                    'forum.destroy' => 'Hapus Forum',
                    'forum-interaksi.join-forum' => 'Join Forum',
                    'forum-interaksi.send-komentar' => 'Kirim Komentar Forum',
                    'forum-interaksi.komentar.edit' => 'Edit Komentar Forum',
                    'forum-interaksi.komentar.update' => 'Update Komentar Forum',
                    'forum-interaksi.komentar.destroy' => 'Hapus Komentar Forum',
                ],
                'permissions' => [
                    'Halaman Forum' => [
                        'forum.index',
                        'forum.datatable',
                        'forum.semua-bahasan',
                        'forum.show',
                    ],
                    'Simpan Forum' => ['forum.store'],
                    'Edit Forum' => ['forum.edit', 'forum.update'],
                    'Hapus Forum' => ['forum.destroy'],
                    'Interaksi Forum' => ['forum-interaksi.join-forum', 'forum-interaksi.send-komentar'],
                    'Moderasi Komentar Forum' => [
                        'forum-interaksi.komentar.edit',
                        'forum-interaksi.komentar.update',
                        'forum-interaksi.komentar.destroy',
                    ],
                ],
            ],

            'Data E Dokumen' => [
                'routes' => [
                    'e-dokumen.index' => 'Halaman Data E Dokumen',
                    'e-dokumen.datatable' => 'Datatable Data E Dokumen',
                    'e-dokumen.lampian-file-main.show' => 'Lihat File E Dokumen',
                    'e-dokumen.store' => 'Simpan Data E Dokumen',
                    'e-dokumen.edit' => 'Edit Data E Dokumen',
                    'e-dokumen.update' => 'Update Data E Dokumen',
                    'e-dokumen.destroy' => 'Hapus Data E Dokumen',
                    'e-dokumen.lampiran-file.store' => 'Upload E Dokumen',
                    'e-dokumen.lampiran-file.destroy' => 'Hapus Upload E Dokumen',
                    'e-dokumen.lampiran-file-main.destroy' => 'Hapus File E Dokumen',
                ],
                'permissions' => [
                    'Halaman Data E Dokumen' => [
                        'e-dokumen.index',
                        'e-dokumen.datatable',
                        'e-dokumen.lampian-file-main.show',
                    ],
                    'Simpan Data E Dokumen' => [
                        'e-dokumen.store',
                        'e-dokumen.lampiran-file.store',
                        'e-dokumen.lampiran-file.destroy',
                        'e-dokumen.lampiran-file-main.destroy',
                    ],
                    'Edit Data E Dokumen' => [
                        'e-dokumen.edit',
                        'e-dokumen.update',
                        'e-dokumen.lampiran-file.store',
                        'e-dokumen.lampiran-file.destroy',
                        'e-dokumen.lampiran-file-main.destroy',
                    ],
                    'Hapus Data E Dokumen' => ['e-dokumen.destroy'],
                ],
            ],

            'Master Jabatan Pegawai' => [
                'routes' => [
                    'data-pegawai.jabatan.index' => 'Halaman Master Jabatan Pegawai',
                    'data-pegawai.jabatan.datatable' => 'Datatable Master Jabatan Pegawai',
                    'data-pegawai.jabatan.store' => 'Simpan Master Jabatan Pegawai',
                    'data-pegawai.jabatan.edit' => 'Edit Master Jabatan Pegawai',
                    'data-pegawai.jabatan.update' => 'Update Master Jabatan Pegawai',
                    'data-pegawai.jabatan.destroy' => 'Hapus Master Jabatan Pegawai',
                ],
                'permissions' => [
                    'Halaman Master Jabatan Pegawai' => [
                        'data-pegawai.jabatan.index',
                        'data-pegawai.jabatan.datatable',
                    ],
                    'Simpan Master Jabatan Pegawai' => ['data-pegawai.jabatan.store'],
                    'Edit Master Jabatan Pegawai' => [
                        'data-pegawai.jabatan.edit',
                        'data-pegawai.jabatan.update',
                    ],
                    'Hapus Master Jabatan Pegawai' => ['data-pegawai.jabatan.destroy'],
                ],
            ],

            'Master Unit Kerja' => [
                'routes' => [
                    'data-pegawai.unit-kerja.index' => 'Halaman Master Unit Kerja',
                    'data-pegawai.unit-kerja.datatable' => 'Datatable Master Unit Kerja',
                    'data-pegawai.unit-kerja.store' => 'Simpan Master Unit Kerja',
                    'data-pegawai.unit-kerja.edit' => 'Edit Master Unit Kerja',
                    'data-pegawai.unit-kerja.update' => 'Update Master Unit Kerja',
                    'data-pegawai.unit-kerja.destroy' => 'Hapus Master Unit Kerja',
                ],
                'permissions' => [
                    'Halaman Master Unit Kerja' => [
                        'data-pegawai.unit-kerja.index',
                        'data-pegawai.unit-kerja.datatable',
                    ],
                    'Simpan Master Unit Kerja' => ['data-pegawai.unit-kerja.store'],
                    'Edit Master Unit Kerja' => [
                        'data-pegawai.unit-kerja.edit',
                        'data-pegawai.unit-kerja.update',
                    ],
                    'Hapus Master Unit Kerja' => ['data-pegawai.unit-kerja.destroy'],
                ],
            ],
        ];
    }
}
