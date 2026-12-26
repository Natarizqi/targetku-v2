<?php

namespace App\Http\Controllers\Web\User;

use App\Http\Controllers\Controller;

use App\Helpers\Helpers;
use App\Http\Requests\User\MenuStoreRequest;
use App\Http\Requests\User\MenuUpdateRequest;
use App\Services\User\MenuService;

use App\Models\Menu;
use App\Models\Permission;

class MenuController extends Controller
{
    public Helpers $helpers;

    public function __construct(private readonly MenuService $menuService)
    {
        $this->middleware(['auth']);
        $this->helpers = Helpers::instance();
    }

    public function index()
    {
        $data['permission'] = Permission::orderBy('name')->get();
        $data['availableRoutes'] = $this->menuService->getAvailableGetRoutes();

        return view('contents.user.menu.index', $data);
    }

    public function store(MenuStoreRequest $request)
    {
        try {
            $this->menuService->createMenu($request->only([
                'namaMenu',
                'urlMenu',
                'urlParam',
                'iconMenu',
                'menuSection',
                'urutanMenu',
                'parentMenu',
                'permissionList',
            ]));

            return $this->helpers->retunJson(200, 'Menu berhasil ditambahkan');
        } catch (\Throwable $th) {
            return $this->helpers->retunJson(400, 'Menu gagal ditambahkan');
        }
    }

    public function edit($id)
    {
        $menu = Menu::with('permissions')->find($id);

        return $menu
            ? $this->helpers->retunJson(200, 'Sukses', $menu)
            : $this->helpers->retunJson(404, 'Menu tidak ditemukan');
    }

    public function update(MenuUpdateRequest $request, $id)
    {
        try {
            $this->menuService->updateMenu((int) $id, $request->only([
                'namaMenu',
                'urlMenu',
                'urlParam',
                'iconMenu',
                'menuSection',
                'urutanMenu',
                'parentMenu',
                'permissionList',
            ]));

            return $this->helpers->retunJson(200, 'Menu berhasil diubah');
        } catch (\Throwable $th) {
            return $this->helpers->retunJson(400, 'Menu gagal diubah');
        }
    }

    public function destroy($id)
    {
        try {
            $result = $this->menuService->deleteMenu((int) $id);

            return $this->helpers->retunJson($result['ok'] ? 200 : 400, $result['message']);
        } catch (\Throwable $th) {
            return $this->helpers->retunJson(400, 'Gagal menghapus menu');
        }
    }

    public function showSelectParentMenu()
    {
        $parentMenu = Menu::where('url', '#')
            ->where('section_menu', '!=', '1')
            ->orderByRaw('CAST(urutan AS UNSIGNED) ASC')
            ->get();

        return $this->helpers->retunJson(200, 'Sukses', $parentMenu);
    }
}
