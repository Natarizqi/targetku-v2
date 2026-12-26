<?php

namespace App\Http\Controllers\Web\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

use App\Helpers\Helpers;
use App\Http\Requests\User\RoutePermissionRequest;

use App\Models\RoutePermission;

class RoutePermissionController extends Controller
{
    public Helpers $helpers;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
    }

    public function index()
    {
        $data['unregisteredRoutes'] = $this->unregisteredRoutes();

        return view('contents.user.rolePermissions.routePermissions.index', $data);
    }

    public function store(RoutePermissionRequest $request)
    {
        $saveData = DB::transaction(fn () => RoutePermission::create([
            'name' => $request->get('permissionRoute'),
            'keterangan' => $request->get('keterangan'),
        ]));

        cache()->flush();

        return $saveData
            ? $this->helpers->retunJson(200, 'Route Permission berhasil ditambahkan')
            : $this->helpers->retunJson(400, 'Route Permission gagal ditambahkan');
    }

    public function edit($id)
    {
        $routePermission = RoutePermission::find($id);

        return $routePermission
            ? $this->helpers->retunJson(200, 'Route Permission ditemukan', $routePermission)
            : $this->helpers->retunJson(404, 'Route Permission tidak ditemukan');
    }

    public function update(RoutePermissionRequest $request, $id)
    {
        $saveData = DB::transaction(fn () => RoutePermission::where('id', $id)->update([
            'name' => $request->get('permissionRoute'),
            'keterangan' => $request->get('keterangan'),
        ]));

        cache()->flush();

        return $saveData
            ? $this->helpers->retunJson(200, 'Route Permission berhasil diupdate')
            : $this->helpers->retunJson(400, 'Route Permission gagal diupdate');
    }

    public function destroy($id)
    {
        $routePermission = RoutePermission::find($id);

        if ($routePermission) {
            DB::transaction(fn () => $routePermission->delete());
            cache()->flush();

            return $this->helpers->retunJson(200, 'Route Permission berhasil dihapus');
        }

        return $this->helpers->retunJson(400, 'Route Permission gagal dihapus');
    }

    /**
     * Deteksi route aplikasi yang dilindungi checkpermission namun belum terdaftar di route_permission.
     *
     * @return array<int, array{name: string, method: string, uri: string}>
     */
    private function unregisteredRoutes(): array
    {
        $registered = array_flip(RoutePermission::pluck('name')->all());
        $unregistered = [];

        foreach (Route::getRoutes() as $route) {
            $name = $route->getName();

            if (! $name || isset($registered[$name])) {
                continue;
            }

            $middlewares = $route->gatherMiddleware();

            if (! in_array('checkpermission', $middlewares, true)) {
                continue;
            }

            $methods = array_values(array_diff($route->methods(), ['HEAD']));

            $unregistered[$name] = [
                'name' => $name,
                'method' => implode('|', $methods),
                'uri' => '/' . ltrim($route->uri(), '/'),
            ];
        }

        ksort($unregistered);

        return array_values($unregistered);
    }
}
