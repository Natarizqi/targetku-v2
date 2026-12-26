<?php

namespace Database\Seeders\Rbac;

class KpiPermissionSeeder extends BasePermissionSeeder
{
    public function definitions(): array
    {
        return [
            'Area Kinerja Utama' => [
                'routes' => [
                    'area-kinerja-utama.index' => 'Halaman Area Kinerja Utama',
                    'area-kinerja-utama.datatable' => 'Datatable Area Kinerja Utama',
                    'area-kinerja-utama.store' => 'Simpan Area Kinerja Utama',
                    'area-kinerja-utama.edit' => 'Edit Area Kinerja Utama',
                    'area-kinerja-utama.update' => 'Update Area Kinerja Utama',
                    'area-kinerja-utama.destroy' => 'Hapus Area Kinerja Utama',
                ],
                'permissions' => [
                    'Halaman Area Kinerja Utama' => [
                        'area-kinerja-utama.index',
                        'area-kinerja-utama.datatable',
                    ],
                    'Simpan Area Kinerja Utama' => ['area-kinerja-utama.store'],
                    'Edit Area Kinerja Utama' => [
                        'area-kinerja-utama.edit',
                        'area-kinerja-utama.update',
                    ],
                    'Hapus Area Kinerja Utama' => ['area-kinerja-utama.destroy'],
                ],
            ],

            'Nama KPI' => [
                'routes' => [
                    'area-kinerja-utama.nama-kpi.index' => 'Halaman Nama KPI',
                    'area-kinerja-utama.nama-kpi.datatable' => 'Datatable Nama KPI',
                    'area-kinerja-utama.nama-kpi.store' => 'Simpan Nama KPI',
                    'area-kinerja-utama.nama-kpi.edit' => 'Edit Nama KPI',
                    'area-kinerja-utama.nama-kpi.update' => 'Update Nama KPI',
                    'area-kinerja-utama.nama-kpi.destroy' => 'Hapus Nama KPI',
                ],
                'permissions' => [
                    'Halaman Nama KPI' => [
                        'area-kinerja-utama.nama-kpi.index',
                        'area-kinerja-utama.nama-kpi.datatable',
                    ],
                    'Simpan Nama KPI' => ['area-kinerja-utama.nama-kpi.store'],
                    'Edit Nama KPI' => [
                        'area-kinerja-utama.nama-kpi.edit',
                        'area-kinerja-utama.nama-kpi.update',
                    ],
                    'Hapus Nama KPI' => ['area-kinerja-utama.nama-kpi.destroy'],
                ],
            ],

            'Data KPI' => [
                'routes' => [
                    'data-kpi.index' => 'Halaman Data KPI',
                    'data-kpi.datatable' => 'Datatable Data KPI',
                    'data-kpi.detail.index' => 'Halaman Detail KPI',
                    'data-kpi.detail.edit' => 'Edit Detail KPI',
                    'data-kpi.detail.update' => 'Update Detail KPI',
                    'data-kpi.store' => 'Simpan Data KPI',
                    'data-kpi.edit' => 'Edit Data KPI',
                    'data-kpi.update' => 'Update Data KPI',
                    'data-kpi.destroy' => 'Hapus Data KPI',
                    'data-kpi.export-excel' => 'Export Excel Data KPI',
                    'data-kpi.export-pdf' => 'Export PDF Data KPI',
                    'data-kpi.list-program-kerja.show' => 'List Program Kerja di KPI',
                    'data-kpi.list-program-kerja.datatable' => 'Datatable Program Kerja di KPI',
                    'data-kpi.program-kerja.store' => 'Simpan Program Kerja di KPI',
                    'data-kpi.program-kerja.destroy' => 'Hapus Program Kerja di KPI',
                    'area-kinerja-utama.list.show' => 'List Area Kinerja Utama',
                    'area-kinerja-utama.nama-kpi.list.show' => 'List Nama KPI',
                ],
                'permissions' => [
                    'Halaman Data KPI' => [
                        'data-kpi.index',
                        'data-kpi.datatable',
                        'data-kpi.detail.index',
                        'data-kpi.list-program-kerja.show',
                        'data-kpi.list-program-kerja.datatable',
                    ],
                    'Simpan Data KPI' => [
                        'area-kinerja-utama.list.show',
                        'area-kinerja-utama.nama-kpi.list.show',
                        'data-kpi.store',
                        'data-kpi.detail.edit',
                        'data-kpi.detail.update',
                        'data-kpi.list-program-kerja.show',
                        'data-kpi.program-kerja.store',
                    ],
                    'Edit Data KPI' => [
                        'area-kinerja-utama.list.show',
                        'area-kinerja-utama.nama-kpi.list.show',
                        'data-kpi.edit',
                        'data-kpi.update',
                    ],
                    'Hapus Data KPI' => [
                        'data-kpi.destroy',
                        'data-kpi.program-kerja.destroy',
                    ],
                    'Export Data KPI' => [
                        'data-kpi.export-excel',
                        'data-kpi.export-pdf',
                    ],
                ],
            ],

            'Laporan Data KPI' => [
                'routes' => [
                    'program-kerja.laporan-by-kpi.index' => 'Laporan Program Kerja By KPI',
                    'program-kerja.laporan-kpi.datatable' => 'Datatable Program Kerja By KPI',
                    'program-kerja.laporan-by-kpi.export-excel' => 'Export Excel Laporan Data KPI',
                    'program-kerja.laporan-by-kpi.export-pdf' => 'Export PDF Laporan Data KPI',
                ],
                'permissions' => [
                    'Halaman Laporan Data KPI' => [
                        'program-kerja.laporan-by-kpi.index',
                        'program-kerja.laporan-kpi.datatable',
                        'data-kpi.list-program-kerja.datatable',
                    ],
                    'Export Laporan Data KPI' => [
                        'program-kerja.laporan-by-kpi.export-excel',
                        'program-kerja.laporan-by-kpi.export-pdf',
                    ],
                ],
            ],
        ];
    }
}
