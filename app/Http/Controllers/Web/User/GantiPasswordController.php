<?php

namespace App\Http\Controllers\Web\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

use App\Http\Requests\User\GantiPasswordRequest;

use App\Helpers\Helpers;
use App\Models\User;

class GantiPasswordController extends Controller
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
        return view('contents.user.gantiPassword.index');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function gantiPassword(GantiPasswordRequest $request)
    {
        $userId = Auth::user()->id;

        // Save User
        $saveData = User::where('id', $userId)->update([
            'password' => \Hash::make($request->get('password'))
        ]);

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Password berhasil diubah') :
            $response = $this->helpers->retunJson(400, 'Password gagal diubah');

        return $response;
    }
}
