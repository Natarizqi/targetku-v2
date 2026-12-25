<?php

namespace App\Http\Controllers\Web\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use App\Http\Requests\User\MenuStoreRequest;
use App\Http\Requests\User\MenuUpdateRequest;

use App\Helpers\Helpers;

use App\Models\Menu;
use App\Models\Permission;

class MenuController extends Controller
{
    public $helpers;
    public $menu;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['auth']);

        $this->helpers = new Helpers;

        $this->menu = new Menu;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // List Permission Select2
        $data['permission'] = Permission::get();

        return view('contents.user.menu.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MenuStoreRequest $request)
    {
        // Data
        $dataMenu = $request->except('_token');

        try {
            DB::beginTransaction();

            $menu = new Menu;

            // Save Menu
            $menu->nama_menu = $request->get('namaMenu');
            $menu->url = \Route::has($request->get('urlMenu')) ? $request->get('urlMenu') : '#';
            $menu->url_param = $request->get('urlParam');
            $menu->icon = $request->get('iconMenu');
            $menu->section_menu = $request->get('menuSection');
            $menu->urutan = $request->get('urutanMenu');
            $menu->parent_menu = $request->get('parentMenu') == 0 ? null : $request->get('parentMenu');

            $saveData = $menu->save();

            // Save Permision Menu
            $menu->permissions()->detach();
            $menu->permissions()->attach($request->get('permissionList'));

            // Save Permission Parent Menu
            if ($request->get('parentMenu')) {
                if (\Route::has($request->get('urlMenu'))) {
                    $menu->syncParentPermissions($request->get('parentMenu'));
                }
            }

            // Reset Cache
            $user = Auth::user();
            cache()->forget('menu-web_' . $user->id);

            $saveData ?
                $response = $this->helpers->retunJson(200, 'Menu Berhasil ditambahkan') :
                $response = $this->helpers->retunJson(400, 'Menu Gagal ditambahkan');

            DB::commit();

            return $response;
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Menu Gagal ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        // Data Menu
        $menu = Menu::with('permissions')->where('id', $id)->first();

        $menu ?
            $response = $this->helpers->retunJson(200, 'Sukses', $menu) :
            $response = $this->helpers->retunJson(404, 'Menu Tidak Ditemukan');

        return $response;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(MenuUpdateRequest $request, $id)
    {
        // Data
        $dataMenu = $request->except('_token');

        try {
            DB::beginTransaction();

            // Save Menu
            $menu = Menu::findOrFail($id);
            $parentMenuSebelum = $menu->parent_menu;

            $menu->nama_menu = $request->get('namaMenu');
            $menu->url = \Route::has($request->get('urlMenu')) ? $request->get('urlMenu') : '#';
            $menu->url_param = $request->get('urlParam');
            $menu->icon = $request->get('iconMenu');
            $menu->section_menu = $request->get('menuSection');
            $menu->urutan = $request->get('urutanMenu');
            $menu->parent_menu = $request->get('parentMenu') == 0 ? null : $request->get('parentMenu');

            $saveData = $menu->save();

            // Save Permission
            if ($request->get('permissionList')) {
                if (\Route::has($request->get('urlMenu'))) {
                    $menu->permissions()->detach();
                    $menu->permissions()->attach($request->get('permissionList'));
                }
            }

            // Save Permission Parent Menu Sebelum
            if ($parentMenuSebelum) {
                $this->menu->syncParentPermissions($parentMenuSebelum);
            }

            // Save Permission Parent Menu Sekarang
            if ($request->get('parentMenu')) {
                $this->menu->syncParentPermissions($request->get('parentMenu'));
            }

            // Reset Cache
            $user = Auth::user();
            cache()->forget('menu-web_' . $user->id);

            $saveData ?
                $response = $this->helpers->retunJson(200, 'Menu Berhasil diubah') :
                $response = $this->helpers->retunJson(400, 'Menu Gagal diubah');

            DB::commit();

            return $response;
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Menu Gagal diubah');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);

        if ($menu->children()->get()->isEmpty()) {
            try {
                DB::beginTransaction();

                $menu->permissions()->detach();

                if ($menu->parent()->get()->isNotEmpty()) {
                    $this->menu->syncParentPermissions($menu->parent_menu);
                }

                $menu->destroy($id);

                $user = Auth::user();
                cache()->forget('menu-web_' . $user->id);

                DB::commit();

                return $this->helpers->retunJson(200, 'Berhasil Hapus');
            } catch (\Throwable $th) {
                DB::rollBack();

                return $this->helpers->retunJson(400, 'Gagal Hapus');
            }
        } else {
            return $this->helpers->retunJson(400, 'Gagal Hapus');
        }
    }

    /**
     * Show Select Parent Menu.
     *
     * @return \Illuminate\Http\Response
     */
    public function showSelectParentMenu()
    {
        // Data Parent Menu
        $parentMenu = Menu::where('url', '#')->get();

        $parentMenu ?
            $response = $this->helpers->retunJson(200, 'Sukses', $parentMenu) :
            $response = $this->helpers->retunJson(404, 'Parent Menu Tidak Ditemukan');

        return $response;
    }
}
