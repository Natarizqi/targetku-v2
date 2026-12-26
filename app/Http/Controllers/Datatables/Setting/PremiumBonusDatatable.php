<?php

namespace App\Http\Controllers\Datatables\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

use App\Models\PremiumBonus;

class PremiumBonusDatatable extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
    }

    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $premiumBonus = PremiumBonus::query()
            ->when($request->filled('unggulan'), fn ($q) => $q->where('unggulan', $request->get('unggulan')));

        return DataTables::of($premiumBonus)
            ->addColumn('judulBonus', function ($premiumBonus) {
                return $premiumBonus->judul;
            })
            ->addColumn('deskripsiBonus', function ($premiumBonus) {
                return view('contents.setting.premiumBonus.customColumn.deskripsi', compact('premiumBonus'));
            })
            ->addColumn('bonusUnggulan', function ($premiumBonus) {
                return view('contents.setting.premiumBonus.customColumn.bonusUnggulan', compact('premiumBonus'));
            })
            ->addColumn('action', function ($premiumBonus) {
                return view('contents.setting.premiumBonus.customColumn.action', compact('premiumBonus'));
            })
            ->addColumn('detailPremiumBonus', function ($premiumBonus) {
                return view('contents.setting.premiumBonus.customColumn.detailPremiumBonus', compact('premiumBonus'));
            })
            ->rawColumns(['deskripsiBonus', 'bonusUnggulan', 'detailPremiumBonus', 'action'])
            ->toJson();
    }
}
