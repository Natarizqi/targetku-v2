<?php

namespace App\Http\Controllers\Web\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

use App\Http\Requests\User\UserStoreRequest;
use App\Http\Requests\User\UserUpdateRequest;
use App\Http\Requests\User\GantiPasswordRequest;
use App\Http\Requests\User\GantiRoleUserRequest;

use App\Helpers\Helpers;

use App\Models\User;
use App\Models\Admin;
use App\Models\Role;

class UserController extends Controller
{
    public $helpers;

    /**
     * Constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->helpers = new Helpers;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['role'] = Role::all();

        return view('contents.user.users.index', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(UserStoreRequest $request)
    {
        try {
            DB::beginTransaction();

            // Save Data
            $admin = Admin::create([
                'username' => $request->get('username')
            ]);

            if ($admin) {
                $saveData = $admin->user()->create([
                    'username' => $request->get('username'),
                    'name' => $request->get('namaUser'),
                    'email' => $request->get('email'),
                    'password' => \Hash::make($request->get('password')),
                    'is_aktif' => $request->get('statusUser'),
                    'nohp' => $request->get('noHp')
                ]);

                $response = $this->helpers->retunJson(200, 'User Berhasil ditambahkan');
            } else {
                $response = $this->helpers->retunJson(400, 'User Gagal ditambahkan');
            }

            DB::commit();

            return $response;
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'User Gagal ditambahkan');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = User::where('id', $id)->first();

        $user ?
            $response = $this->helpers->retunJson(200, 'User ditemukan', $user) :
            $response = $this->helpers->retunJson(404, 'User tidak ditemukan');

        return $response;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UserUpdateRequest $request, $id)
    {
        // Data Lama
        $user = User::where('id', $id)->first();

        try {
            DB::beginTransaction();

            // Save Data
            $saveData = User::where('id', $id)->update([
                'username' => $request->get('username'),
                'name' => $request->get('namaUser'),
                'email' => $request->get('email'),
                'is_aktif' => $request->get('statusUser'),
                'nohp' => $request->get('noHp')
            ]);

            if ($saveData) {
                $admin = Admin::where('id', $user->user_id)->update([
                    'username' => $request->get('username')
                ]);

                $saveData = User::where('id', $id)->update([
                    'username' => $request->get('username'),
                    'name' => $request->get('namaUser'),
                    'email' => $request->get('email'),
                    'is_aktif' => $request->get('statusUser'),
                    'nohp' => $request->get('noHp')
                ]);

                $response = $this->helpers->retunJson(200, 'User Berhasil diubah');
            } else {
                $response = $this->helpers->retunJson(400, 'User Gagal diubah');
            }

            DB::commit();

            return $response;
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'User Gagal diubah');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // Data Lama
        $user = User::where('id', $id)->first();

        if (empty($user)) {
            return $this->helpers->retunJson(400, 'User Gagal dihapus');
        }

        if ($user->type_web == 'user') {
            return $this->helpers->retunJson(400, 'User Gagal dihapus');
        }

        $admin = Admin::where('id', $user->user_id)->first();

        if (empty($admin)) {
            return $this->helpers->retunJson(400, 'User Gagal dihapus');
        }

        try {
            DB::beginTransaction();

            $admin->destroy($user->user_id);
            $user->destroy($id);

            DB::commit();

            return $this->helpers->retunJson(200, 'User Berhasil dihapus');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'User Gagal dihapus');
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function gantiPassword(GantiPasswordRequest $request, $id)
    {
        // Save User
        $saveData = User::where('id', $id)->update([
            'password' => \Hash::make($request->get('password'))
        ]);

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Password berhasil diubah') :
            $response = $this->helpers->retunJson(400, 'Password gagal diubah');

        return $response;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storeRole(GantiRoleUserRequest $request, $id)
    {
        // Data
        $data = $request->except(
            '_token'
        );

        $user = User::where('id', $id)->first();

        if ($user) {
            $saveData = $user->roles()->sync($data['role']);
        }

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Role berhasil ditambahkan pada user') :
            $response = $this->helpers->retunJson(400, 'Role gagal ditambahkan pada user');

        return $response;
    }
}
