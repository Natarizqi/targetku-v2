<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

use App\Models\Menu;
use App\Models\SistemParameter;
use App\Models\User;

use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        config(['app.locale' => 'id']);
        setlocale(LC_TIME, 'id');
        Carbon::setLocale('id');

        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        Auth::provider('cached', function ($app, array $config) {
            return new CachedUserProvider($app['hash'], $config['model']);
        });

        $dataUser = new User;
        Gate::before(function ($user, $ability) use ($dataUser) {
            Gate::define($ability, function ($user) use ($ability, $dataUser) {
                $cekPermission = $dataUser->checkPermissionUserCheckPermission($user->id, [$ability]);

                return $cekPermission->isNotEmpty();
            });
        });

        View::composer('layouts.app', function ($view) {
            $user = Auth::user();
            $dataMenu = null;
            $globalLabel = [];

            if ($user) {
                $dataPermissions = new User;
                $permissions = $dataPermissions->checkPermissionUser($user->id);

                if ($permissions) {
                    $dataMenu = cache()->remember('menu-web_' . $user->id, 1000, function () use ($permissions) {
                        return Menu::whereNull('parent_menu')
                            ->orderByRaw('CAST(urutan AS UNSIGNED) ASC')
                            ->checkPermission($permissions)
                            ->with(['children' => function ($query) use ($permissions) {
                                $query->orderByRaw('CAST(urutan AS UNSIGNED) ASC')
                                    ->checkPermission($permissions)
                                    ->with(['children' => function ($query) use ($permissions) {
                                        $query->orderByRaw('CAST(urutan AS UNSIGNED) ASC')
                                            ->checkPermission($permissions);
                                    }]);
                            }])
                            ->get();
                    });

                    $defaultAvaUser = asset('assets/media/avatars/avatar.png');
                    $sistemParameter = new SistemParameter;
                    $defaultParameter = $sistemParameter->settingDefault();

                    $globalLabel = [
                        'default_logo_menu_manajemen' => $defaultParameter['defaultLogoMenuManajemen'] ?? '',
                        'default_logo_sidebar' => $defaultParameter['defaultLogoSidebar'] ?? '',
                        'default_logo_mobile' => $defaultParameter['defaultLogoMobile'] ?? '',
                        'default_favicon' => $defaultParameter['defaultFavicon'] ?? '',
                        'logo_menu_manajemen' => $defaultParameter['LogoMenuManajemen'] ?? '',
                        'logo_sidebar' => $defaultParameter['LogoSidebar'] ?? '',
                        'logo_mobile' => $defaultParameter['LogoMobile'] ?? '',
                        'favicon' => $defaultParameter['Favicon'] ?? '',
                        'ava_user' => '',
                        'default_ava_user' => $defaultAvaUser,
                        'logo_lembaga' => '',
                    ];
                }
            }

            $view->with('menu', $dataMenu)->with('globalLabel', $globalLabel);
        });

        View::composer('layouts.landing', function ($view) {
            $sistemParameter = new SistemParameter;
            $globalLabel = $sistemParameter->settingDefault();

            $view->with('globalLabel', $globalLabel);
        });

        Model::preventLazyLoading(! app()->isProduction());
    }
}
