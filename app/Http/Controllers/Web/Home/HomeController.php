<?php

namespace App\Http\Controllers\Web\Home;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

use App\Services\Home\DashboardService;

use App\Models\SistemParameter;

class HomeController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService,
        private readonly SistemParameter $sistemParameter,
    ) {}

    public function index()
    {
        return view('contents.home.landing', [
            'globalLabel' => $this->sistemParameter->settingDefault(),
            'merchant' => collect([]),
        ]);
    }

    public function dashboard()
    {
        return view('contents.home.index', $this->dashboardService->getSummary(Auth::user()));
    }
}
