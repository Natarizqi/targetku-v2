<?php

namespace App\Http\Controllers\Web\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

use App\Helpers\Helpers;
use App\Http\Requests\User\GantiPasswordRequest;

use App\Models\User;

class GantiPasswordController extends Controller
{
    public Helpers $helpers;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
    }

    public function index()
    {
        return view('contents.user.gantiPassword.index');
    }

    public function gantiPassword(GantiPasswordRequest $request)
    {
        $user = Auth::user();

        if (! $request->filled('current_password')) {
            return $this->helpers->retunJson(422, 'Inputan Error. Mohon Cek Ulang', [
                'current_password' => ['Password saat ini tidak boleh kosong'],
            ]);
        }

        if (! Hash::check((string) $request->input('current_password'), (string) $user->password)) {
            return $this->helpers->retunJson(422, 'Inputan Error. Mohon Cek Ulang', [
                'current_password' => ['Password saat ini tidak sesuai'],
            ]);
        }

        $saveData = DB::transaction(fn () => User::where('id', $user->id)->update([
            'password' => Hash::make((string) $request->get('password')),
        ]));

        if ($saveData) {
            $request->session()->regenerate();
            $request->session()->regenerateToken();

            return $this->helpers->retunJson(200, 'Password berhasil diubah');
        }

        return $this->helpers->retunJson(400, 'Password gagal diubah');
    }
}
