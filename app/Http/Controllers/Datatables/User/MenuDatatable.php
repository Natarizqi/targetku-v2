<?php

namespace App\Http\Controllers\Datatables\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

use App\Models\Menu;

class MenuDatatable extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->menu = new Menu;
    }

    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        // $menu = Menu::with(['parent', 'permissions']);
        $menu = $this->menu->menuTree();

        return DataTables::of($menu)
            ->addColumn('section_menu', function ($menu){
                return view('contents.user.menu.customColumn.section', compact('menu'));
            })
            ->addColumn('urls', function ($menu){
                return view('contents.user.menu.customColumn.url', compact('menu'));
            })
            ->addColumn('parent_menu', function ($menu){
                return view('contents.user.menu.customColumn.parent', compact('menu'));
            })
            ->addColumn('icon', function ($menu){
                return view('contents.user.menu.customColumn.icon', compact('menu'));
            })
            ->addColumn('hak_akses', function ($menu){
                return view('contents.user.menu.customColumn.hakAkses', compact('menu'));
            })
            ->addColumn('urutan_menu', function ($menu){
                return view('contents.user.menu.customColumn.urutanmenu', compact('menu'));
            })
            ->addColumn('action', function($menu){
                return view('contents.user.menu.customColumn.action', compact('menu'));
            })
            ->skipPaging()
            ->toJson();
    }
}