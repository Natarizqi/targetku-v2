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
            // 1. Organisasi & Kolaborasi
            ['nama' => 'Organisasi & Kolaborasi', 'section' => 1, 'urutan' => 1],
            [
                'nama' => 'Instansi & SDM',
                'icon' => 'ki-filled ki-office-bag',
                'urutan' => 2,
                'children' => [
                    ['nama' => 'Data Instansi', 'url' => 'data-instansi.index'],
                    ['nama' => 'Data Manajemen / SDM', 'url' => 'data-manajemen.index'],
                    ['nama' => 'Data Karyawan / Anggota', 'url' => 'data-karyawan.index'],
                ],
            ],
            [
                'nama' => 'E-Dokumen',
                'url' => 'e-dokumen.index',
                'icon' => 'ki-filled ki-folder',
                'urutan' => 3,
            ],
            [
                'nama' => 'Forum Diskusi',
                'url' => 'forum.semua-bahasan',
                'extra_perm_routes' => ['forum.index'],
                'icon' => 'ki-filled ki-messages',
                'urutan' => 4,
            ],

            // 2. Operasional
            ['nama' => 'Operasional', 'section' => 1, 'urutan' => 5],
            [
                'nama' => 'Master Data',
                'icon' => 'ki-filled ki-category',
                'urutan' => 6,
                'children' => [
                    ['nama' => 'Area Kinerja & Nama KPI', 'url' => 'area-kinerja-utama.index'],
                    ['nama' => 'Jabatan Pegawai', 'url' => 'data-pegawai.jabatan.index'],
                    ['nama' => 'Unit Kerja', 'url' => 'data-pegawai.unit-kerja.index'],
                    ['nama' => 'Jenis Pekerjaan', 'url' => 'jenis-pekerjaan.index'],
                    ['nama' => 'Prioritas Pekerjaan', 'url' => 'prioritas-pekerjaan.index'],
                ],
            ],
            [
                'nama' => 'KPI',
                'url' => 'data-kpi.index',
                'icon' => 'ki-filled ki-chart-line-up',
                'urutan' => 7,
            ],
            [
                'nama' => 'Program Kerja',
                'url' => 'program-kerja.semua.index',
                'icon' => 'ki-filled ki-briefcase',
                'urutan' => 8,
            ],
            [
                'nama' => 'Laporan',
                'icon' => 'ki-filled ki-chart-simple',
                'urutan' => 9,
                'children' => [
                    ['nama' => 'Laporan Monev Aktifitas', 'url' => 'program-kerja.laporan-by-manajemen.index'],
                    ['nama' => 'Laporan Program Kerja', 'url' => 'program-kerja.laporan-by-program-kerja.index'],
                    ['nama' => 'Laporan KPI', 'url' => 'program-kerja.laporan-by-kpi.index'],
                ],
            ],

            // 3. Katalog & Bantuan
            ['nama' => 'Katalog & Bantuan', 'section' => 1, 'urutan' => 10],
            [
                'nama' => 'Promosi Produk',
                'url' => 'list-promosi-produk.index',
                'extra_perm_routes' => ['promosi-produk.index'],
                'icon' => 'ki-filled ki-discount',
                'urutan' => 11,
            ],
            [
                'nama' => 'Premium Bonus',
                'url' => 'list-premium-bonus.index',
                'extra_perm_routes' => ['premium-bonus.index'],
                'icon' => 'ki-filled ki-gift',
                'urutan' => 12,
            ],
            [
                'nama' => 'Panduan Sistem',
                'url' => 'list-panduan-sistem.index',
                'extra_perm_routes' => ['panduan-sistem.index'],
                'icon' => 'ki-filled ki-book-open',
                'urutan' => 13,
            ],

            // 4. Administrasi
            ['nama' => 'Administrasi', 'section' => 1, 'urutan' => 14],
            [
                'nama' => 'User & Role',
                'icon' => 'ki-filled ki-shield-tick',
                'urutan' => 15,
                'children' => [
                    ['nama' => 'Data User', 'url' => 'user.index'],
                    ['nama' => 'Role & Permission', 'url' => 'role.index'],
                    ['nama' => 'Menu', 'url' => 'menu.index'],
                ],
            ],
            [
                'nama' => 'Paket Subscribe',
                'url' => 'setting.paket-subscribe.index',
                'icon' => 'ki-filled ki-wallet',
                'urutan' => 16,
            ],
            [
                'nama' => 'Pengaturan Sistem',
                'url' => 'pengaturan-tampilan.index',
                'extra_perm_routes' => ['setting.pesan-sistem.index', 'setting.term.index'],
                'icon' => 'ki-filled ki-setting-2',
                'urutan' => 17,
            ],
        ];

        $menuModel = new Menu;
        $keptMenuIds = [];

        $resolvePerms = function (array $item) use ($routePermMap, $allPermissionIds): array {
            $routes = array_filter(array_merge([$item['url'] ?? null], $item['extra_perm_routes'] ?? []));
            $permIds = [];
            foreach ($routes as $r) {
                $permIds = array_merge($permIds, $routePermMap[$r] ?? []);
            }
            $permIds = array_values(array_unique($permIds));

            if (empty($permIds) && ! empty($allPermissionIds)) {
                return [$allPermissionIds[0]];
            }

            return $permIds;
        };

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
            $keptMenuIds[] = $menu->id;

            if (! empty($item['children'])) {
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
                    $keptMenuIds[] = $childMenu->id;

                    $childMenu->permissions()->sync($resolvePerms($child));
                }
            } elseif (! $isSection && ! empty($item['url'])) {
                $menu->permissions()->sync($resolvePerms($item));
            }
        }

        // Prune stale menus that are no longer part of the structure (children first, then parents)
        $staleMenus = Menu::whereNotIn('id', $keptMenuIds)
            ->orderByRaw('CASE WHEN parent_menu IS NULL THEN 1 ELSE 0 END')
            ->get();

        foreach ($staleMenus as $stale) {
            $stale->permissions()->detach();
            $stale->delete();
        }

        // Sync parent permissions for all group menus
        foreach (Menu::whereIn('id', $keptMenuIds)->whereNull('parent_menu')->where('section_menu', '0')->get() as $parent) {
            if (Menu::where('parent_menu', $parent->id)->exists()) {
                $menuModel->syncParentPermissions($parent->id);
            }
        }
    }
}
