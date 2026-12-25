<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuLengkapSeeder extends Seeder
{
    public function run(): void
    {
        // Map every route name to its permission IDs from route_permission + permission_has_route_permission
        $routePermMap = DB::table('route_permission')
            ->join('permission_has_route_permission', 'permission_has_route_permission.route_permission_id', '=', 'route_permission.id')
            ->select('route_permission.name as route', 'permission_has_route_permission.permission_id')
            ->get()
            ->groupBy('route')
            ->map(fn ($rows) => $rows->pluck('permission_id')->unique()->values()->all())
            ->all();

        $allPermissionIds = DB::table('permissions')->pluck('id')->all();

        $structure = [
            ['nama' => 'Operasional', 'section' => 1, 'urutan' => 1],
            [
                'nama' => 'Instansi & SDM',
                'icon' => 'ki-filled ki-office-bag',
                'urutan' => 2,
                'children' => [
                    ['nama' => 'Data Instansi', 'url' => 'data-instansi.index'],
                    ['nama' => 'Data Manajemen / SDM', 'url' => 'data-manajemen.index'],
                    ['nama' => 'Setting Profil', 'url' => 'setting-profil.index'],
                    ['nama' => 'Master Jabatan', 'url' => 'data-pegawai.jabatan.index'],
                    ['nama' => 'Master Unit Kerja', 'url' => 'data-pegawai.unit-kerja.index'],
                    ['nama' => 'E-Dokumen', 'url' => 'e-dokumen.index'],
                    ['nama' => 'Forum Diskusi', 'url' => 'forum.index'],
                    ['nama' => 'Semua Bahasan Forum', 'url' => 'forum.semua-bahasan'],
                ],
            ],
            [
                'nama' => 'KPI',
                'icon' => 'ki-filled ki-chart-line-up',
                'urutan' => 3,
                'children' => [
                    ['nama' => 'Data KPI', 'url' => 'data-kpi.index'],
                    ['nama' => 'Master Area Kinerja', 'url' => 'area-kinerja-utama.index'],
                ],
            ],
            [
                'nama' => 'Program Kerja',
                'icon' => 'ki-filled ki-briefcase',
                'urutan' => 4,
                'children' => [
                    ['nama' => 'Semua Program Kerja', 'url' => 'program-kerja.semua.index'],
                    ['nama' => 'Master Jenis Pekerjaan', 'url' => 'jenis-pekerjaan.index'],
                    ['nama' => 'Master Prioritas Pekerjaan', 'url' => 'prioritas-pekerjaan.index'],
                ],
            ],
            [
                'nama' => 'Laporan',
                'icon' => 'ki-filled ki-chart-simple',
                'urutan' => 5,
                'children' => [
                    ['nama' => 'Laporan Monev Aktifitas', 'url' => 'program-kerja.laporan-by-manajemen.index'],
                    ['nama' => 'Laporan Program Kerja', 'url' => 'program-kerja.laporan-by-program-kerja.index'],
                    ['nama' => 'Laporan KPI', 'url' => 'program-kerja.laporan-by-kpi.index'],
                ],
            ],

            ['nama' => 'Katalog & Informasi', 'section' => 1, 'urutan' => 6],
            ['nama' => 'Promosi Produk', 'url' => 'list-promosi-produk.index', 'icon' => 'ki-filled ki-discount', 'urutan' => 7],
            ['nama' => 'Premium Bonus', 'url' => 'list-premium-bonus.index', 'icon' => 'ki-filled ki-gift', 'urutan' => 8],
            ['nama' => 'Panduan Sistem', 'url' => 'list-panduan-sistem.index', 'icon' => 'ki-filled ki-book-open', 'urutan' => 9],

            ['nama' => 'Manajemen Akses', 'section' => 1, 'urutan' => 10],
            [
                'nama' => 'User & Role',
                'icon' => 'ki-filled ki-shield-tick',
                'urutan' => 11,
                'children' => [
                    ['nama' => 'Data User', 'url' => 'user.index'],
                    ['nama' => 'Role & Permission', 'url' => 'role.index'],
                    ['nama' => 'Menu', 'url' => 'menu.index'],
                ],
                'prune_other_children' => true,
            ],

            ['nama' => 'Pengaturan', 'section' => 1, 'urutan' => 12],
            [
                'nama' => 'Pengaturan Sistem',
                'icon' => 'ki-filled ki-setting-2',
                'urutan' => 13,
                'children' => [
                    ['nama' => 'Pengaturan Tampilan', 'url' => 'pengaturan-tampilan.index'],
                    ['nama' => 'Pesan Sistem', 'url' => 'setting.pesan-sistem.index'],
                    ['nama' => 'Syarat & Kebijakan', 'url' => 'setting.term.index'],
                    ['nama' => 'Paket Subscribe Instansi', 'url' => 'setting.paket-subscribe.index'],
                    ['nama' => 'Paket Subscribe Manajemen', 'url' => 'setting.paket-subscribe-manajemen.index'],
                    ['nama' => 'Kelola Promosi Produk', 'url' => 'promosi-produk.index'],
                    ['nama' => 'Kelola Premium Bonus', 'url' => 'premium-bonus.index'],
                    ['nama' => 'Kelola Panduan Sistem', 'url' => 'panduan-sistem.index'],
                ],
            ],
        ];

        $menuModel = new Menu;

        foreach ($structure as $item) {
            $isSection = ! empty($item['section']);
            $menu = Menu::updateOrCreate(
                [
                    'nama_menu' => $item['nama'],
                    'parent_menu' => null,
                ],
                [
                    'url' => $item['url'] ?? '#',
                    'url_param' => null,
                    'icon' => $item['icon'] ?? null,
                    'section_menu' => $isSection ? '1' : '0',
                    'urutan' => (string) $item['urutan'],
                ]
            );

            if (! empty($item['children'])) {
                $keptChildIds = [];

                foreach ($item['children'] as $idx => $child) {
                    $childMenu = Menu::updateOrCreate(
                        [
                            'nama_menu' => $child['nama'],
                            'parent_menu' => $menu->id,
                        ],
                        [
                            'url' => $child['url'],
                            'url_param' => null,
                            'icon' => $child['icon'] ?? null,
                            'section_menu' => '0',
                            'urutan' => (string) ($idx + 1),
                        ]
                    );

                    $keptChildIds[] = $childMenu->id;

                    $permIds = $routePermMap[$child['url']] ?? [];
                    if (! empty($permIds)) {
                        $childMenu->permissions()->sync($permIds);
                    } elseif (! empty($allPermissionIds)) {
                        $childMenu->permissions()->sync([$allPermissionIds[0]]);
                    }
                }

                if (! empty($item['prune_other_children'])) {
                    Menu::where('parent_menu', $menu->id)
                        ->whereNotIn('id', $keptChildIds)
                        ->get()
                        ->each(function (Menu $stale) {
                            $stale->permissions()->detach();
                            $stale->delete();
                        });
                }

                $menuModel->syncParentPermissions($menu->id);
            } elseif (! $isSection && ! empty($item['url'])) {
                $permIds = $routePermMap[$item['url']] ?? [];
                if (! empty($permIds)) {
                    $menu->permissions()->sync($permIds);
                } elseif (! empty($allPermissionIds)) {
                    $menu->permissions()->sync([$allPermissionIds[0]]);
                }
            }
        }
    }
}
