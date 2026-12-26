<?php

namespace Database\Seeders\Rbac;

class SettingPermissionSeeder extends BasePermissionSeeder
{
    public function definitions(): array
    {
        return [
            'Menu' => [
                'routes' => [
                    'menu.index' => 'Halaman Menu',
                    'menu.datatable' => 'Datatable Menu',
                    'menu.store' => 'Simpan Menu',
                    'menu.edit' => 'Edit Menu',
                    'menu.update' => 'Update Menu',
                    'menu.destroy' => 'Hapus Menu',
                    'menu.select-parent' => 'Select Parent Menu',
                ],
                'permissions' => [
                    'Halaman Menu' => ['menu.index', 'menu.datatable'],
                    'Simpan Menu' => ['menu.store', 'menu.select-parent'],
                    'Edit Menu' => ['menu.edit', 'menu.update', 'menu.select-parent'],
                    'Hapus Menu' => ['menu.destroy'],
                ],
            ],

            'Pesan Sistem' => [
                'routes' => [
                    'setting.pesan-sistem.index' => 'Halaman Pesan Sistem',
                    'setting.pesan-sistem.datatable' => 'Datatable Pesan Sistem',
                    'setting.pesan-sistem.store' => 'Simpan Pesan Sistem',
                    'setting.pesan-sistem.edit' => 'Edit Pesan Sistem',
                    'setting.pesan-sistem.update' => 'Update Pesan Sistem',
                    'setting.pesan-sistem.destroy' => 'Hapus Pesan Sistem',
                ],
                'permissions' => [
                    'Halaman Pesan Sistem' => ['setting.pesan-sistem.index', 'setting.pesan-sistem.datatable'],
                    'Simpan Pesan Sistem' => ['setting.pesan-sistem.store'],
                    'Edit Pesan Sistem' => ['setting.pesan-sistem.edit', 'setting.pesan-sistem.update'],
                    'Hapus Pesan Sistem' => ['setting.pesan-sistem.destroy'],
                ],
            ],

            'Setting Terms' => [
                'routes' => [
                    'setting.term.index' => 'Halaman Setting Terms',
                    'setting.term.datatable' => 'Datatable Setting Terms',
                    'setting.term.show' => 'Lihat Setting Terms',
                    'setting.term.store' => 'Simpan Setting Terms',
                    'setting.term.edit' => 'Edit Setting Terms',
                    'setting.term.update' => 'Update Setting Terms',
                    'setting.term.destroy' => 'Hapus Setting Terms',
                ],
                'permissions' => [
                    'Halaman Setting Terms' => ['setting.term.index', 'setting.term.datatable', 'setting.term.show'],
                    'Simpan Setting Terms' => ['setting.term.store'],
                    'Edit Setting Terms' => ['setting.term.edit', 'setting.term.update'],
                    'Hapus Setting Terms' => ['setting.term.destroy'],
                ],
            ],

            'Pengaturan Tampilan' => [
                'routes' => [
                    'pengaturan-tampilan.index' => 'Halaman Pengaturan Tampilan',
                    'pengaturan-tampilan.show' => 'Lihat Pengaturan Tampilan',
                    'pengaturan-tampilan.upload' => 'Upload Pengaturan Tampilan',
                    'pengaturan-tampilan.edit' => 'Edit Pengaturan Tampilan',
                    'pengaturan-tampilan.delete' => 'Hapus Upload Pengaturan Tampilan',
                ],
                'permissions' => [
                    'Halaman Pengaturan Tampilan' => ['pengaturan-tampilan.index', 'pengaturan-tampilan.show'],
                    'Simpan Pengaturan Tampilan' => ['pengaturan-tampilan.upload'],
                    'Edit Pengaturan Tampilan' => ['pengaturan-tampilan.edit'],
                    'Hapus Pengaturan Tampilan' => ['pengaturan-tampilan.delete'],
                ],
            ],

            'Paket Subscribe' => [
                'routes' => [
                    'setting.paket-subscribe.index' => 'Halaman Paket Subscribe',
                    'setting.paket-subscribe.datatable' => 'Datatable Paket Subscribe',
                    'setting.paket-subscribe.riwayat-datatable' => 'Datatable Riwayat Subscribe',
                    'setting.paket-subscribe.store' => 'Simpan Paket Subscribe',
                    'setting.paket-subscribe.edit' => 'Edit Paket Subscribe',
                    'setting.paket-subscribe.update' => 'Update Paket Subscribe',
                    'setting.paket-subscribe.destroy' => 'Hapus Paket Subscribe',
                ],
                'permissions' => [
                    'Halaman Paket Subscribe' => [
                        'setting.paket-subscribe.index',
                        'setting.paket-subscribe.datatable',
                        'setting.paket-subscribe.riwayat-datatable',
                    ],
                    'Simpan Paket Subscribe' => ['setting.paket-subscribe.store'],
                    'Edit Paket Subscribe' => ['setting.paket-subscribe.edit', 'setting.paket-subscribe.update'],
                    'Hapus Paket Subscribe' => ['setting.paket-subscribe.destroy'],
                ],
            ],

            'Data Promosi Produk' => [
                'routes' => [
                    'promosi-produk.index' => 'Halaman Data Promosi Produk',
                    'promosi-produk.datatable' => 'Datatable Data Promosi Produk',
                    'promosi-produk.thumbnail.show' => 'Lihat File Thumbnail Promosi Produk',
                    'promosi-produk.store' => 'Simpan Data Promosi Produk',
                    'promosi-produk.edit' => 'Edit Data Promosi Produk',
                    'promosi-produk.update' => 'Update Data Promosi Produk',
                    'promosi-produk.destroy' => 'Hapus Data Promosi Produk',
                    'promosi-produk.file-upload.store' => 'Upload Thumbnail Promosi Produk',
                    'promosi-produk.file-upload.destroy' => 'Hapus Upload Thumbnail Promosi Produk',
                    'promosi-produk.file-upload-main.destroy' => 'Hapus File Thumbnail Promosi Produk',
                ],
                'permissions' => [
                    'Halaman Data Promosi Produk' => [
                        'promosi-produk.index',
                        'promosi-produk.datatable',
                        'promosi-produk.thumbnail.show',
                    ],
                    'Simpan Data Promosi Produk' => [
                        'promosi-produk.store',
                        'promosi-produk.file-upload.store',
                        'promosi-produk.file-upload.destroy',
                        'promosi-produk.file-upload-main.destroy',
                    ],
                    'Edit Data Promosi Produk' => [
                        'promosi-produk.edit',
                        'promosi-produk.update',
                        'promosi-produk.file-upload.store',
                        'promosi-produk.file-upload.destroy',
                        'promosi-produk.file-upload-main.destroy',
                    ],
                    'Hapus Data Promosi Produk' => ['promosi-produk.destroy'],
                ],
            ],

            'Data Promosi Produk Show' => [
                'routes' => [
                    'list-promosi-produk.index' => 'Halaman Data Promosi Produk Show',
                ],
                'permissions' => [
                    'Halaman Data Promosi Produk Show' => [
                        'list-promosi-produk.index',
                        'promosi-produk.thumbnail.show',
                    ],
                ],
            ],

            'Data Premium Bonus' => [
                'routes' => [
                    'premium-bonus.index' => 'Halaman Data Premium Bonus',
                    'premium-bonus.datatable' => 'Datatable Data Premium Bonus',
                    'premium-bonus.thumbnail.show' => 'Lihat File Thumbnail Premium Bonus',
                    'premium-bonus.lampian-file-main.show' => 'Lihat File Lampiran File Premium Bonus',
                    'premium-bonus.store' => 'Simpan Data Premium Bonus',
                    'premium-bonus.edit' => 'Edit Data Premium Bonus',
                    'premium-bonus.update' => 'Update Data Premium Bonus',
                    'premium-bonus.destroy' => 'Hapus Data Premium Bonus',
                    'premium-bonus.file-upload.store' => 'Upload Thumbnail Premium Bonus',
                    'premium-bonus.file-upload.destroy' => 'Hapus Upload Thumbnail Premium Bonus',
                    'premium-bonus.file-upload-main.destroy' => 'Hapus File Thumbnail Premium Bonus',
                    'premium-bonus.lampiran-file.store' => 'Upload Lampiran File Premium Bonus',
                    'premium-bonus.lampiran-file.destroy' => 'Hapus Upload Lampiran File Premium Bonus',
                    'premium-bonus.lampiran-file-main.destroy' => 'Hapus File Lampiran File Premium Bonus',
                ],
                'permissions' => [
                    'Halaman Data Premium Bonus' => [
                        'premium-bonus.index',
                        'premium-bonus.datatable',
                        'premium-bonus.thumbnail.show',
                        'premium-bonus.lampian-file-main.show',
                    ],
                    'Simpan Data Premium Bonus' => [
                        'premium-bonus.store',
                        'premium-bonus.file-upload.store',
                        'premium-bonus.file-upload.destroy',
                        'premium-bonus.file-upload-main.destroy',
                        'premium-bonus.lampiran-file.store',
                        'premium-bonus.lampiran-file.destroy',
                        'premium-bonus.lampiran-file-main.destroy',
                    ],
                    'Edit Data Premium Bonus' => [
                        'premium-bonus.edit',
                        'premium-bonus.update',
                        'premium-bonus.file-upload.store',
                        'premium-bonus.file-upload.destroy',
                        'premium-bonus.file-upload-main.destroy',
                        'premium-bonus.lampiran-file.store',
                        'premium-bonus.lampiran-file.destroy',
                        'premium-bonus.lampiran-file-main.destroy',
                    ],
                    'Hapus Data Premium Bonus' => ['premium-bonus.destroy'],
                ],
            ],

            'Data Premium Bonus Show' => [
                'routes' => [
                    'list-premium-bonus.index' => 'Halaman Data Premium Bonus Show',
                ],
                'permissions' => [
                    'Halaman Data Premium Bonus Show' => [
                        'list-premium-bonus.index',
                        'premium-bonus.thumbnail.show',
                        'premium-bonus.lampian-file-main.show',
                    ],
                ],
            ],

            'Data Panduan Sistem' => [
                'routes' => [
                    'panduan-sistem.index' => 'Halaman Data Panduan Sistem',
                    'panduan-sistem.datatable' => 'Datatable Data Panduan Sistem',
                    'panduan-sistem.thumbnail.show' => 'Lihat File Thumbnail Panduan Sistem',
                    'panduan-sistem.lampian-file-main.show' => 'Lihat File Lampiran File Panduan Sistem',
                    'panduan-sistem.store' => 'Simpan Data Panduan Sistem',
                    'panduan-sistem.edit' => 'Edit Data Panduan Sistem',
                    'panduan-sistem.update' => 'Update Data Panduan Sistem',
                    'panduan-sistem.destroy' => 'Hapus Data Panduan Sistem',
                    'panduan-sistem.file-upload.store' => 'Upload Thumbnail Panduan Sistem',
                    'panduan-sistem.file-upload.destroy' => 'Hapus Upload Thumbnail Panduan Sistem',
                    'panduan-sistem.file-upload-main.destroy' => 'Hapus File Thumbnail Panduan Sistem',
                    'panduan-sistem.lampiran-file.store' => 'Upload Lampiran File Panduan Sistem',
                    'panduan-sistem.lampiran-file.destroy' => 'Hapus Upload Lampiran File Panduan Sistem',
                    'panduan-sistem.lampiran-file-main.destroy' => 'Hapus File Lampiran File Panduan Sistem',
                ],
                'permissions' => [
                    'Halaman Data Panduan Sistem' => [
                        'panduan-sistem.index',
                        'panduan-sistem.datatable',
                        'panduan-sistem.thumbnail.show',
                        'panduan-sistem.lampian-file-main.show',
                    ],
                    'Simpan Data Panduan Sistem' => [
                        'panduan-sistem.store',
                        'panduan-sistem.file-upload.store',
                        'panduan-sistem.file-upload.destroy',
                        'panduan-sistem.file-upload-main.destroy',
                        'panduan-sistem.lampiran-file.store',
                        'panduan-sistem.lampiran-file.destroy',
                        'panduan-sistem.lampiran-file-main.destroy',
                    ],
                    'Edit Data Panduan Sistem' => [
                        'panduan-sistem.edit',
                        'panduan-sistem.update',
                        'panduan-sistem.file-upload.store',
                        'panduan-sistem.file-upload.destroy',
                        'panduan-sistem.file-upload-main.destroy',
                        'panduan-sistem.lampiran-file.store',
                        'panduan-sistem.lampiran-file.destroy',
                        'panduan-sistem.lampiran-file-main.destroy',
                    ],
                    'Hapus Data Panduan Sistem' => ['panduan-sistem.destroy'],
                ],
            ],

            'Data Panduan Sistem Show' => [
                'routes' => [
                    'list-panduan-sistem.index' => 'Halaman Data Panduan Sistem Show',
                ],
                'permissions' => [
                    'Halaman Data Panduan Sistem Show' => [
                        'list-panduan-sistem.index',
                        'panduan-sistem.thumbnail.show',
                        'panduan-sistem.lampian-file-main.show',
                    ],
                ],
            ],
        ];
    }
}
