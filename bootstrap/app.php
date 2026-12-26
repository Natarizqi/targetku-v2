<?php

use App\Http\Middleware\CheckAksesProgramKerja;
use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\CheckUserExpired;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function (): void {
            Route::middleware('web')->group(function (): void {
                require base_path('routes/datatable.php');

                // Web module routes
                require base_path('routes/web/user.php');
                require base_path('routes/web/programKerja.php');
                require base_path('routes/web/setting.php');
                require base_path('routes/web/instansi.php');
                require base_path('routes/web/kpi.php');

                // Datatable module routes
                require base_path('routes/datatable/user.php');
                require base_path('routes/datatable/programKerja.php');
                require base_path('routes/datatable/setting.php');
                require base_path('routes/datatable/instansi.php');
                require base_path('routes/datatable/kpi.php');
            });
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->appendToGroup('web', SecurityHeaders::class);

        $middleware->alias([
            'checkpermission' => CheckPermission::class,
            'checkuserexpired' => CheckUserExpired::class,
            'checkaksesproker' => CheckAksesProgramKerja::class,
        ]);

        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo('/dashboard');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
