<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdministratorController extends Controller
{
    public function index()
    {
        $admins = User::role('admin')->latest()->get();
        return view('administrators.index', compact('admins'));
    }

    public function create()
    {
        return view('administrators.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_active' => true,
        ]);

        $user->assignRole('admin');

        // UPDATE REDIRECT
        return redirect()->route('admin.administrators.index')->with('success', 'Admin berhasil ditambahkan');
    }

    public function edit(User $administrator)
    {
        return view('administrators.edit', compact('administrator'));
    }

    public function update(Request $request, User $administrator)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username,'.$administrator->id,
            'email' => 'required|email|unique:users,email,'.$administrator->id,
        ]);

        $data = $request->only(['name', 'username', 'email']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $administrator->update($data);

        // UPDATE REDIRECT
        return redirect()->route('admin.administrators.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(User $administrator)
    {
        if ($administrator->id == auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri!');
        }
        $administrator->delete();
        
        // UPDATE REDIRECT
        return redirect()->route('admin.administrators.index')->with('success', 'Admin berhasil dihapus');
    }
}