<?php

namespace App\Http\Controllers\Datatables\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\PromosiProduk;

use Yajra\DataTables\Facades\DataTables;

class PromosiProdukDatatable extends Controller
{
    public function __invoke(Request $request)
    {
        $promosiProduk = PromosiProduk::query();

        return DataTables::of($promosiProduk)
            ->addColumn('judulPromosi', function ($promosiProduk) {
                return $promosiProduk->judul;
            })
            ->addColumn('deskripsiPromosi', function ($promosiProduk) {
                return view('contents.setting.promosiProduk.customColumn.deskripsi', \compact('promosiProduk'));
            })
            ->addColumn('action', function ($promosiProduk) {
                return view('contents.setting.promosiProduk.customColumn.action', \compact('promosiProduk'));
            })
            ->addColumn('detailPromosiProduk', function ($promosiProduk) {
                return view('contents.setting.promosiProduk.customColumn.detail', compact('promosiProduk'));
            })
            ->rawColumns(['deskripsiPromosi', 'detailPromosiProduk', 'action'])
            ->toJson();
    }
}
