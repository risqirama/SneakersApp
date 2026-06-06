<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        $users = User::orderBy('nama')->get();

        return view('pengguna.index', compact('users'));
    }

    public function create()
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        return view('pengguna.create');
    }

    public function store(Request $request)
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        $data = $request->validate([
            'nama' => 'required|string|max:150',
            'username' => 'required|string|max:100|unique:users,username',
            'password' => 'required|string|min:6',
        ]);

        $data['password'] = Hash::make($data['password']);
        $data['role'] = 'admin';

        User::create($data);

        return redirect()->route('pengguna.index');
    }

    public function edit($id)
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        $user = User::findOrFail($id);

        return view('pengguna.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        $user = User::findOrFail($id);

        $data = $request->validate([
            'nama' => 'required|string|max:150',
            'username' => 'required|string|max:100|unique:users,username,' . $user->id_user . ',id_user',
            'password' => 'nullable|string|min:6',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $data['role'] = 'admin';

        $user->update($data);

        return redirect()->route('pengguna.index');
    }

    public function destroy($id)
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('pengguna.index');
    }
}
