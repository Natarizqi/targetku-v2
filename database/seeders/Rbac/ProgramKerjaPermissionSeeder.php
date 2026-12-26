<?php

namespace Database\Seeders\Rbac;

class ProgramKerjaPermissionSeeder extends BasePermissionSeeder
{
    public function definitions(): array
    {
        return [
            'Jenis Pekerjaan' => [
                'routes' => [
                    'jenis-pekerjaan.index' => 'Halaman Jenis Pekerjaan',
                    'jenis-pekerjaan.datatable' => 'Datatable Jenis Pekerjaan',
                    'jenis-pekerjaan.store' => 'Simpan Jenis Pekerjaan',
                    'jenis-pekerjaan.edit' => 'Edit Jenis Pekerjaan',
                    'jenis-pekerjaan.update' => 'Update Jenis Pekerjaan',
                    'jenis-pekerjaan.destroy' => 'Hapus Jenis Pekerjaan',
                ],
                'permissions' => [
                    'Halaman Jenis Pekerjaan' => ['jenis-pekerjaan.index', 'jenis-pekerjaan.datatable'],
                    'Simpan Jenis Pekerjaan' => ['jenis-pekerjaan.store'],
                    'Edit Jenis Pekerjaan' => ['jenis-pekerjaan.edit', 'jenis-pekerjaan.update'],
                    'Hapus Jenis Pekerjaan' => ['jenis-pekerjaan.destroy'],
                ],
            ],

            'Prioritas Pekerjaan' => [
                'routes' => [
                    'prioritas-pekerjaan.index' => 'Halaman Prioritas Pekerjaan',
                    'prioritas-pekerjaan.datatable' => 'Datatable Prioritas Pekerjaan',
                    'prioritas-pekerjaan.store' => 'Simpan Prioritas Pekerjaan',
                    'prioritas-pekerjaan.edit' => 'Edit Prioritas Pekerjaan',
                    'prioritas-pekerjaan.update' => 'Update Prioritas Pekerjaan',
                    'prioritas-pekerjaan.destroy' => 'Hapus Prioritas Pekerjaan',
                ],
                'permissions' => [
                    'Halaman Prioritas Pekerjaan' => ['prioritas-pekerjaan.index', 'prioritas-pekerjaan.datatable'],
                    'Simpan Prioritas Pekerjaan' => ['prioritas-pekerjaan.store'],
                    'Edit Prioritas Pekerjaan' => ['prioritas-pekerjaan.edit', 'prioritas-pekerjaan.update'],
                    'Hapus Prioritas Pekerjaan' => ['prioritas-pekerjaan.destroy'],
                ],
            ],

            'Program Kerja' => [
                'routes' => [
                    'program-kerja.semua.index' => 'Halaman Program Kerja',
                    'program-kerja.semua.datatable' => 'Datatable Program Kerja',
                    'program-kerja.semua.store' => 'Simpan Program Kerja',
                    'program-kerja.semua.edit' => 'Edit Program Kerja',
                    'program-kerja.semua.update' => 'Update Program Kerja',
                    'program-kerja.semua.destroy' => 'Hapus Program Kerja',
                    'program-kerja.semua.pilihan-leader' => 'Pilihan Leader Program Kerja',
                    'program-kerja.semua.update-status' => 'Ubah Cepat Status Program Kerja',
                    'program-kerja.semua.export-excel' => 'Export Semua Program Kerja Excel',
                    'program-kerja.semua.export-pdf' => 'Export Semua Program Kerja PDF',
                    'program-kerja.list-kategori.show' => 'Daftar Kategori Program Kerja',
                    'program-kerja.rencana-terpadu.index' => 'Halaman Rencana Terpadu (KPI, Proker, Pekerjaan)',
                    'program-kerja.rencana-terpadu.options' => 'Opsi Dinamis Rencana Terpadu',
                    'program-kerja.rencana-terpadu.store' => 'Simpan Rencana Terpadu',
                ],
                'permissions' => [
                    'Halaman Program Kerja' => [
                        'program-kerja.semua.index',
                        'program-kerja.semua.datatable',
                        'program-kerja.list-kategori.show',
                        'program-kerja.rencana-terpadu.index',
                        'program-kerja.rencana-terpadu.options',
                    ],
                    'Simpan Program Kerja' => [
                        'program-kerja.semua.store',
                        'program-kerja.semua.pilihan-leader',
                        'program-kerja.rencana-terpadu.store',
                    ],
                    'Edit Program Kerja' => [
                        'program-kerja.semua.edit',
                        'program-kerja.semua.update',
                        'program-kerja.semua.pilihan-leader',
                        'program-kerja.semua.update-status',
                    ],
                    'Hapus Program Kerja' => ['program-kerja.semua.destroy'],
                    'Export Semua Program Kerja' => [
                        'program-kerja.semua.export-excel',
                        'program-kerja.semua.export-pdf',
                    ],
                ],
            ],

            'Laporan Program Kerja By Manajemen' => [
                'routes' => [
                    'program-kerja.laporan-by-manajemen.index' => 'Halaman Laporan Program Kerja By Manajemen',
                    'program-kerja.laporan-by-manajemen.export-excel' => 'Export Excel Laporan Program Kerja By Manajemen',
                    'program-kerja.laporan-by-manajemen.export-pdf' => 'Export PDF Laporan Program Kerja By Manajemen',
                ],
                'permissions' => [
                    'Halaman Laporan Program Kerja By Manajemen' => ['program-kerja.laporan-by-manajemen.index'],
                    'Export Laporan Program Kerja By Manajemen' => [
                        'program-kerja.laporan-by-manajemen.export-excel',
                        'program-kerja.laporan-by-manajemen.export-pdf',
                    ],
                ],
            ],

            'Laporan Program Kerja By Program Kerja' => [
                'routes' => [
                    'program-kerja.laporan-by-program-kerja.index' => 'Halaman Laporan Program Kerja By Program Kerja',
                    'program-kerja.laporan-program-kerja.datatable' => 'Datatable Laporan Program Kerja By Program Kerja',
                    'program-kerja.laporan-by-program-kerja.export-excel' => 'Export Excel Laporan Program Kerja By Program Kerja',
                    'program-kerja.laporan-by-program-kerja.export-pdf' => 'Export PDF Laporan Program Kerja By Program Kerja',
                ],
                'permissions' => [
                    'Halaman Laporan Program Kerja By Program Kerja' => [
                        'program-kerja.laporan-by-program-kerja.index',
                        'program-kerja.laporan-program-kerja.datatable',
                    ],
                    'Export Laporan Program Kerja By Program Kerja' => [
                        'program-kerja.laporan-by-program-kerja.export-excel',
                        'program-kerja.laporan-by-program-kerja.export-pdf',
                    ],
                ],
            ],

            'Lihat Program Kerja' => [
                'routes' => [
                    'program-kerja.lihat.index' => 'Halaman Lihat Program Kerja',
                ],
                'permissions' => [
                    'Halaman Lihat Program Kerja' => ['program-kerja.lihat.index'],
                ],
            ],

            'Biaya Program Kerja' => [
                'routes' => [
                    'program-kerja.biaya.index' => 'Halaman Biaya Program Kerja',
                    'program-kerja.biaya.edit' => 'Edit Biaya Program Kerja',
                    'program-kerja.biaya.store' => 'Simpan Biaya Program Kerja',
                ],
                'permissions' => [
                    'Halaman Biaya Program Kerja' => ['program-kerja.biaya.index', 'program-kerja.biaya.edit'],
                    'Simpan Biaya Program Kerja' => ['program-kerja.biaya.store'],
                ],
            ],

            'Dokumen Program Kerja' => [
                'routes' => [
                    'program-kerja.dokumen.index' => 'Halaman Dokumen Program Kerja',
                    'program-kerja.dokumen.show' => 'Lihat Dokumen Program Kerja',
                    'program-kerja.dokumen.upload.store' => 'Upload Dokumen Program Kerja',
                    'program-kerja.dokumen.hapus.destroy' => 'Hapus Dokumen Program Kerja',
                ],
                'permissions' => [
                    'Halaman Dokumen Program Kerja' => ['program-kerja.dokumen.index', 'program-kerja.dokumen.show'],
                    'Simpan Dokumen Program Kerja' => ['program-kerja.dokumen.upload.store'],
                    'Hapus Dokumen Program Kerja' => ['program-kerja.dokumen.hapus.destroy'],
                ],
            ],

            'Pekerjaan' => [
                'routes' => [
                    'program-kerja.pekerjaan.index' => 'Halaman Pekerjaan',
                    'program-kerja.pekerjaan.datatable' => 'Datatable Pekerjaan',
                    'program-kerja.pekerjaan.show' => 'Detail Pekerjaan Program Kerja',
                    'program-kerja.pekerjaan.kanban-data' => 'Data Kanban Board Pekerjaan',
                    'program-kerja.pekerjaan.export-excel' => 'Export Excel Pekerjaan',
                    'program-kerja.pekerjaan.export-pdf' => 'Export PDF Pekerjaan',
                    'program-kerja.pekerjaan.pilih-leader' => 'Pilih Leader Pekerjaan',
                    'program-kerja.pekerjaan.update-biaya' => 'Update Biaya Digunakan Program Kerja',
                    'program-kerja.pekerjaan.store' => 'Simpan Pekerjaan',
                    'program-kerja.pekerjaan.edit' => 'Edit Pekerjaan',
                    'program-kerja.pekerjaan.update' => 'Update Pekerjaan',
                    'program-kerja.pekerjaan.update-status' => 'Ubah Cepat Status Pekerjaan',
                    'program-kerja.pekerjaan.destroy' => 'Hapus Pekerjaan',
                    'program-kerja.pekerjaan.validasi' => 'Validasi Pekerjaan',
                    'program-kerja.pekerjaan.import.store' => 'Import Pekerjaan',
                ],
                'permissions' => [
                    'Halaman Pekerjaan' => [
                        'program-kerja.pekerjaan.index',
                        'program-kerja.pekerjaan.datatable',
                        'program-kerja.pekerjaan.show',
                        'program-kerja.pekerjaan.kanban-data',
                        'program-kerja.pekerjaan.export-excel',
                        'program-kerja.pekerjaan.export-pdf',
                    ],
                    'Simpan Pekerjaan' => [
                        'program-kerja.pekerjaan.pilih-leader',
                        'program-kerja.pekerjaan.update-biaya',
                        'program-kerja.pekerjaan.store',
                    ],
                    'Edit Pekerjaan' => [
                        'program-kerja.pekerjaan.pilih-leader',
                        'program-kerja.pekerjaan.update-biaya',
                        'program-kerja.pekerjaan.edit',
                        'program-kerja.pekerjaan.update',
                        'program-kerja.pekerjaan.update-status',
                    ],
                    'Hapus Pekerjaan' => ['program-kerja.pekerjaan.destroy'],
                    'Validasi Pekerjaan' => ['program-kerja.pekerjaan.validasi'],
                    'Import Pekerjaan' => ['program-kerja.pekerjaan.import.store'],
                ],
            ],

            'Pengaturan Program Kerja' => [
                'routes' => [
                    'program-kerja.pengaturan.index' => 'Halaman Pengaturan Program Kerja',
                    'program-kerja.pengaturan.edit' => 'Edit Pengaturan Program Kerja',
                    'program-kerja.pengaturan.store' => 'Simpan Pengaturan Program Kerja',
                ],
                'permissions' => [
                    'Halaman Pengaturan Program Kerja' => [
                        'program-kerja.pengaturan.index',
                        'program-kerja.pengaturan.edit',
                    ],
                    'Simpan Pengaturan Program Kerja' => ['program-kerja.pengaturan.store'],
                ],
            ],

            'Data Anggota Program Kerja' => [
                'routes' => [
                    'program-kerja-pekerjaan.anggota.show' => 'Lihat Data Anggota Program Kerja',
                    'program-kerja-pekerjaan.anggota.store' => 'Simpan Data Anggota Program Kerja',
                    'program-kerja-pekerjaan.anggota.destroy' => 'Hapus Data Anggota Program Kerja',
                ],
                'permissions' => [
                    'Halaman Data Anggota Program Kerja' => ['program-kerja-pekerjaan.anggota.show'],
                    'Simpan Data Anggota Program Kerja' => ['program-kerja-pekerjaan.anggota.store'],
                    'Hapus Data Anggota Program Kerja' => ['program-kerja-pekerjaan.anggota.destroy'],
                ],
            ],

            'KPI Program Kerja' => [
                'routes' => [
                    'program-kerja.kpi.index' => 'Halaman KPI Program Kerja',
                    'program-kerja.kpi.datatable' => 'Datatable KPI Program Kerja',
                    'program-kerja.kpi.store' => 'Simpan KPI Program Kerja',
                    'program-kerja.kpi.edit' => 'Edit KPI Program Kerja',
                    'program-kerja.kpi.update' => 'Update KPI Program Kerja',
                    'program-kerja.kpi.destroy' => 'Hapus KPI Program Kerja',
                ],
                'permissions' => [
                    'Halaman KPI Program Kerja' => ['program-kerja.kpi.index', 'program-kerja.kpi.datatable'],
                    'Simpan KPI Program Kerja' => ['program-kerja.kpi.store'],
                    'Edit KPI Program Kerja' => ['program-kerja.kpi.edit', 'program-kerja.kpi.update'],
                    'Hapus KPI Program Kerja' => ['program-kerja.kpi.destroy'],
                ],
            ],

            'Unit Kerja Program Kerja' => [
                'routes' => [
                    'program-kerja.unit-kerja.datatable' => 'Datatable Unit Kerja Program Kerja',
                    'program-kerja.unit-kerja.store' => 'Simpan Unit Kerja Program Kerja',
                    'program-kerja.unit-kerja.edit' => 'Edit Unit Kerja Program Kerja',
                    'program-kerja.unit-kerja.update' => 'Update Unit Kerja Program Kerja',
                    'program-kerja.unit-kerja.destroy' => 'Hapus Unit Kerja Program Kerja',
                ],
                'permissions' => [
                    'Halaman Unit Kerja Program Kerja' => ['program-kerja.unit-kerja.datatable'],
                    'Simpan Unit Kerja Program Kerja' => [
                        'program-kerja.unit-kerja.store',
                        'data-pegawai.unit-kerja-list.show',
                    ],
                    'Edit Unit Kerja Program Kerja' => [
                        'program-kerja.unit-kerja.edit',
                        'program-kerja.unit-kerja.update',
                        'data-pegawai.unit-kerja-list.show',
                    ],
                    'Hapus Unit Kerja Program Kerja' => ['program-kerja.unit-kerja.destroy'],
                ],
            ],
        ];
    }
}
