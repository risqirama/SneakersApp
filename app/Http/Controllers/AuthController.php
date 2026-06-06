<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function index()
    {
        if (session('id_user')) {
            return redirect('/dashboard');
        }

        return view('login');
    }

    public function login(Request $request)
    {
        $user = User::where('username', $request->username)->first();

        if ($user && (Hash::check($request->password, $user->password) || $user->password == md5($request->password))) {
            session([
                'id_user' => $user->id_user,
                'username' => $user->username
            ]);

            return redirect('/dashboard');
        }

        return back()->with('error', 'Username atau Password salah');
    }

    public function logout()
    {
        session()->flush();

        return redirect('/');
    }
}