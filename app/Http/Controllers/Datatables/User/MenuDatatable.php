<?php

namespace App\Http\Controllers\Datatables\User;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class MenuDatatable extends Controller
{
    private Menu $menu;

    public function __construct()
    {
        $this->menu = new Menu;
    }

    public function __invoke(Request $request)
    {
        $menu = $this->menu->menuTree();

        return DataTables::of($menu)
            ->addColumn('nama_menu', fn ($menu) => view('contents.user.menu.customColumn.namaMenu', compact('menu')))
            ->addColumn('section_menu', fn ($menu) => view('contents.user.menu.customColumn.section', compact('menu')))
            ->addColumn('urls', fn ($menu) => view('contents.user.menu.customColumn.url', compact('menu')))
            ->addColumn('parent_menu', fn ($menu) => view('contents.user.menu.customColumn.parent', compact('menu')))
            ->addColumn('icon', fn ($menu) => view('contents.user.menu.customColumn.icon', compact('menu')))
            ->addColumn('hak_akses', fn ($menu) => view('contents.user.menu.customColumn.hakAkses', compact('menu')))
            ->addColumn('urutan_menu', fn ($menu) => view('contents.user.menu.customColumn.urutanmenu', compact('menu')))
            ->addColumn('action', fn ($menu) => view('contents.user.menu.customColumn.action', compact('menu')))
            ->rawColumns(['nama_menu', 'section_menu', 'urls', 'parent_menu', 'icon', 'hak_akses', 'urutan_menu', 'action'])
            ->skipPaging()
            ->toJson();
    }
}
