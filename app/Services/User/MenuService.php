<?php

namespace App\Services\User;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

use App\Models\Menu;

class MenuService
{
    public function createMenu(array $data): Menu
    {
        return DB::transaction(function () use ($data) {
            $isSection = (string) ($data['menuSection'] ?? '0') === '1';
            $urlInput = $isSection ? '#' : ($data['urlMenu'] ?? '#');
            $validUrl = (! $isSection && $urlInput && Route::has($urlInput)) ? $urlInput : '#';
            $parentId = ($isSection || empty($data['parentMenu']) || (string) $data['parentMenu'] === '0')
                ? null
                : (int) $data['parentMenu'];

            $menu = new Menu;
            $menu->nama_menu = $data['namaMenu'];
            $menu->url = $validUrl;
            $menu->url_param = $isSection ? null : ($data['urlParam'] ?? null);
            $menu->icon = $isSection ? null : ($data['iconMenu'] ?? null);
            $menu->section_menu = $isSection ? '1' : '0';
            $menu->urutan = $data['urutanMenu'] ?? null;
            $menu->parent_menu = $parentId;
            $menu->save();

            $permissions = (! $isSection && ! empty($data['permissionList'])) ? (array) $data['permissionList'] : [];
            $menu->permissions()->sync($permissions);

            if ($parentId && $validUrl !== '#') {
                $menu->syncParentPermissions($parentId);
            }

            cache()->flush();

            return $menu;
        });
    }

    public function updateMenu(int $id, array $data): Menu
    {
        return DB::transaction(function () use ($id, $data) {
            $menu = Menu::findOrFail($id);
            $parentBefore = $menu->parent_menu;

            $isSection = (string) ($data['menuSection'] ?? '0') === '1';
            $urlInput = $isSection ? '#' : ($data['urlMenu'] ?? '#');
            $validUrl = (! $isSection && $urlInput && Route::has($urlInput)) ? $urlInput : '#';
            $parentId = ($isSection || empty($data['parentMenu']) || (string) $data['parentMenu'] === '0')
                ? null
                : (int) $data['parentMenu'];

            $menu->nama_menu = $data['namaMenu'];
            $menu->url = $validUrl;
            $menu->url_param = $isSection ? null : ($data['urlParam'] ?? null);
            $menu->icon = $isSection ? null : ($data['iconMenu'] ?? null);
            $menu->section_menu = $isSection ? '1' : '0';
            $menu->urutan = $data['urutanMenu'] ?? null;
            $menu->parent_menu = $parentId;
            $menu->save();

            if ($isSection) {
                $menu->permissions()->detach();
            } elseif (! empty($data['permissionList']) && $validUrl !== '#') {
                $menu->permissions()->sync((array) $data['permissionList']);
            }

            if ($parentBefore) {
                $menu->syncParentPermissions($parentBefore);
            }

            if ($parentId) {
                $menu->syncParentPermissions($parentId);
            }

            cache()->flush();

            return $menu;
        });
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function deleteMenu(int $id): array
    {
        $menu = Menu::find($id);

        if (! $menu) {
            return ['ok' => false, 'message' => 'Menu tidak ditemukan'];
        }

        if ($menu->children()->exists()) {
            return ['ok' => false, 'message' => 'Menu masih memiliki sub-menu. Hapus sub-menu terlebih dahulu.'];
        }

        $parentId = $menu->parent_menu;

        DB::transaction(function () use ($menu, $parentId) {
            $menu->permissions()->detach();
            $menu->delete();

            if ($parentId) {
                (new Menu)->syncParentPermissions($parentId);
            }
        });

        cache()->flush();

        return ['ok' => true, 'message' => 'Menu berhasil dihapus'];
    }

    /**
     * Daftar route GET bernama yang tidak membutuhkan parameter wajib (cocok untuk tautan sidebar).
     *
     * @return array<int, array{name: string, uri: string}>
     */
    public function getAvailableGetRoutes(): array
    {
        $excludedPrefixes = ['ignition.', 'livewire.', 'sanctum.', 'storage.', 'debugbar.'];
        $excludedExact = ['login', 'logout', 'register'];
        $routes = [];

        foreach (Route::getRoutes() as $route) {
            $name = $route->getName();

            if (! $name || ! in_array('GET', $route->methods(), true)) {
                continue;
            }

            if (in_array($name, $excludedExact, true)) {
                continue;
            }

            $skip = false;

            foreach ($excludedPrefixes as $prefix) {
                if (str_starts_with($name, $prefix)) {
                    $skip = true;
                    break;
                }
            }

            if ($skip) {
                continue;
            }

            // Hanya tampilkan route tanpa parameter wajib agar bisa dibuka langsung dari menu
            if (preg_match('/\{[^?}]+\}/', $route->uri())) {
                continue;
            }

            $routes[$name] = [
                'name' => $name,
                'uri' => '/' . ltrim($route->uri(), '/'),
            ];
        }

        ksort($routes);

        return array_values($routes);
    }
}
