<?php

namespace App\Http\Controllers\Web\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

use App\Helpers\Helpers;
use App\Http\Requests\User\GantiPasswordRequest;
use App\Http\Requests\User\GantiRoleUserRequest;
use App\Http\Requests\User\UserStoreRequest;
use App\Http\Requests\User\UserUpdateRequest;
use App\Services\User\UserService;

use App\Models\Role;
use App\Models\User;

class UserController extends Controller
{
    public Helpers $helpers;

    public function __construct(private readonly UserService $userService)
    {
        $this->helpers = Helpers::instance();
    }

    public function index()
    {
        $data['role'] = Role::orderBy('name')->get();

        return view('contents.user.users.index', $data);
    }

    public function store(UserStoreRequest $request)
    {
        try {
            $this->userService->createUser($request->only([
                'username',
                'namaUser',
                'email',
                'password',
                'statusUser',
                'noHp',
                'role',
            ]));

            return $this->helpers->retunJson(200, 'User berhasil ditambahkan');
        } catch (\Throwable $th) {
            return $this->helpers->retunJson(400, 'User gagal ditambahkan');
        }
    }

    public function edit($id)
    {
        $user = User::with('roles:id,name')->find($id);

        return $user
            ? $this->helpers->retunJson(200, 'User ditemukan', $user)
            : $this->helpers->retunJson(404, 'User tidak ditemukan');
    }

    public function update(UserUpdateRequest $request, $id)
    {
        try {
            $updated = $this->userService->updateUser((int) $id, $request->only([
                'username',
                'namaUser',
                'email',
                'statusUser',
                'noHp',
            ]));

            return $updated
                ? $this->helpers->retunJson(200, 'User berhasil diubah')
                : $this->helpers->retunJson(400, 'User gagal diubah');
        } catch (\Throwable $th) {
            return $this->helpers->retunJson(400, 'User gagal diubah');
        }
    }

    public function destroy($id)
    {
        try {
            $result = $this->userService->deleteUser((int) $id, (int) Auth::id());

            return $this->helpers->retunJson($result['ok'] ? 200 : 400, $result['message']);
        } catch (\Throwable $th) {
            return $this->helpers->retunJson(400, 'User gagal dihapus');
        }
    }

    public function gantiPassword(GantiPasswordRequest $request, $id)
    {
        $updated = $this->userService->changePassword((int) $id, (string) $request->get('password'));

        return $updated
            ? $this->helpers->retunJson(200, 'Password berhasil diubah')
            : $this->helpers->retunJson(400, 'Password gagal diubah');
    }

    public function storeRole(GantiRoleUserRequest $request, $id)
    {
        $updated = $this->userService->assignRoles((int) $id, (array) $request->input('role', []));

        return $updated
            ? $this->helpers->retunJson(200, 'Role berhasil diperbarui pada user')
            : $this->helpers->retunJson(400, 'Role gagal diperbarui pada user');
    }
}
