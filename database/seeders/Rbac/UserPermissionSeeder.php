<?php

namespace Database\Seeders\Rbac;

class UserPermissionSeeder extends BasePermissionSeeder
{
    public function definitions(): array
    {
        return [
            'Data User' => [
                'routes' => [
                    'user.index' => 'Halaman Data User',
                    'user.datatable' => 'Datatable Data User',
                    'user.store' => 'Simpan Data User',
                    'user.edit' => 'Edit Data User',
                    'user.update' => 'Update Data User',
                    'user.destroy' => 'Hapus Data User',
                    'user.ganti-password.update' => 'Ganti Password',
                    'user.role.store' => 'Simpan Role di User',
                ],
                'permissions' => [
                    'Halaman Data User' => ['user.index', 'user.datatable'],
                    'Simpan Data User' => ['user.store', 'user.ganti-password.update', 'user.role.store'],
                    'Edit Data User' => ['user.edit', 'user.update', 'user.ganti-password.update', 'user.role.store'],
                    'Hapus Data User' => ['user.destroy'],
                ],
            ],

            'Route Permission' => [
                'routes' => [
                    'route-permission.index' => 'Halaman Route Permission',
                    'route-permission.datatable' => 'Datatable Route Permission',
                    'route-permission.store' => 'Simpan Route Permission',
                    'route-permission.edit' => 'Edit Route Permission',
                    'route-permission.update' => 'Update Route Permission',
                    'route-permission.destroy' => 'Hapus Route Permission',
                ],
                'permissions' => [
                    'Halaman Route Permission' => ['route-permission.index', 'route-permission.datatable'],
                    'Simpan Route Permission' => ['route-permission.store'],
                    'Edit Route Permission' => ['route-permission.edit', 'route-permission.update'],
                    'Hapus Route Permission' => ['route-permission.destroy'],
                ],
            ],

            'Grup Permission' => [
                'routes' => [
                    'grup-permission.index' => 'Halaman Grup Permission',
                    'grup-permission.datatable' => 'Datatable Grup Permission',
                    'grup-permission.store' => 'Simpan Grup Permission',
                    'grup-permission.edit' => 'Edit Grup Permission',
                    'grup-permission.update' => 'Update Grup Permission',
                    'grup-permission.destroy' => 'Hapus Grup Permission',
                ],
                'permissions' => [
                    'Halaman Grup Permission' => ['grup-permission.index', 'grup-permission.datatable'],
                    'Simpan Grup Permission' => ['grup-permission.store'],
                    'Edit Grup Permission' => ['grup-permission.edit', 'grup-permission.update'],
                    'Hapus Grup Permission' => ['grup-permission.destroy'],
                ],
            ],

            'Permission' => [
                'routes' => [
                    'permission.index' => 'Halaman Permission',
                    'permission.datatable' => 'Datatable Permission',
                    'permission.store' => 'Simpan Permission',
                    'permission.edit' => 'Edit Permission',
                    'permission.update' => 'Update Permission',
                    'permission.destroy' => 'Hapus Permission',
                    'permission.list-route-permission.datatable' => 'Datatable Route Permission di Permission',
                    'permission.list-route-permission.show' => 'Lihat Route Permission di Permission',
                    'permission.route-permission.store' => 'Simpan Route Permission di Permission',
                    'permission.route-permission.destroy' => 'Hapus Route Permission di Permission',
                ],
                'permissions' => [
                    'Halaman Permission' => [
                        'permission.index',
                        'permission.datatable',
                        'permission.list-route-permission.datatable',
                    ],
                    'Simpan Permission' => [
                        'permission.store',
                        'permission.route-permission.store',
                        'permission.list-route-permission.show',
                    ],
                    'Edit Permission' => [
                        'permission.edit',
                        'permission.update',
                        'permission.route-permission.store',
                        'permission.list-route-permission.show',
                    ],
                    'Hapus Permission' => [
                        'permission.destroy',
                        'permission.route-permission.destroy',
                    ],
                ],
            ],

            'Role' => [
                'routes' => [
                    'role.index' => 'Halaman Role',
                    'role.datatable' => 'Datatable Role',
                    'role.store' => 'Simpan Role',
                    'role.edit' => 'Edit Role',
                    'role.update' => 'Update Role',
                    'role.destroy' => 'Hapus Role',
                    'role.list-permission.show' => 'Lihat Permission di Role',
                    'role.permission.store' => 'Simpan Permission di Role',
                ],
                'permissions' => [
                    'Halaman Role' => ['role.index', 'role.datatable', 'role.list-permission.show'],
                    'Simpan Role' => ['role.store', 'role.permission.store'],
                    'Edit Role' => ['role.edit', 'role.update'],
                    'Hapus Role' => ['role.destroy'],
                ],
            ],

            'Ganti Password' => [
                'routes' => [
                    'ganti-password.index' => 'Halaman Ganti Password',
                    'ganti-password.store' => 'Simpan Ganti Password',
                ],
                'permissions' => [
                    'Halaman Ganti Password' => ['ganti-password.index'],
                    'Simpan Ganti Password' => ['ganti-password.store'],
                    'Edit Ganti Password' => ['ganti-password.store'],
                ],
            ],
        ];
    }
}
