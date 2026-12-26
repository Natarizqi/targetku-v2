<?php

namespace App\Http\Controllers\Web\Home;

use App\Helpers\Helpers;
use App\Http\Controllers\Controller;

class ListPanduanSistemController extends Controller
{
    public $helpers;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
    }

    public function index()
    {
        return view('contents.setting.panduanSistem.listPanduanSistem');
    }
}
