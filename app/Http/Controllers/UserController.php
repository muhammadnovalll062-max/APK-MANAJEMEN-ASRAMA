<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('role')->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'id_role'  => 'required|exists:roles,id_role',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password,
            'id_role'  => $request->id_role,
        ]);

        return redirect()->route('users.index')
            ->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user  = User::findOrFail($id);
        $roles = Role::all();

        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // ❌ Admin tidak boleh edit dirinya sendiri (opsional tapi DISARANKAN)
        if ($user->id === auth()->id()) {
            return back()->withErrors('Tidak boleh mengubah akun sendiri.');
        }

        $request->validate([
            'name'    => 'required|max:100',
            'email'   => 'required|email|unique:users,email,' . $user->id,
            'id_role' => 'required|exists:roles,id_role',
        ]);

        $user->update([
            'name'    => $request->name,
            'email'   => $request->email,
            'id_role' => $request->id_role,
        ]);

        return redirect()->route('users.index')
            ->with('success', 'User berhasil diperbarui');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // ❌ Admin tidak boleh hapus dirinya sendiri
        if ($user->id === auth()->id()) {
            return back()->withErrors('Tidak boleh menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User berhasil dihapus');
    }
}
