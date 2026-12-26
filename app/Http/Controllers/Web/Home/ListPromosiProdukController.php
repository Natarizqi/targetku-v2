<?php

namespace App\Http\Controllers\Web\Home;

use App\Http\Controllers\Controller;

use App\Helpers\Helpers;

class ListPromosiProdukController extends Controller
{
    public $helpers;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
    }

    public function index()
    {
        return view('contents.setting.promosiProduk.listPromosiProduk');
    }
}
