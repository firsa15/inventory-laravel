<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{

    public function index()
    {
        $admins = User::all();
        return view('admin.index', compact('admins'));
    }

    // tambah admin baru
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6'
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    return redirect()->route('admin.index')->with('success', 'Admin berhasil ditambahkan');
}


    // Update admin
    public function update(Request $request, $id)
    {
        $request->validate([
            'emailadmin' => 'required|email',
            'passwordbaru' => 'nullable|min:6'
        ]);

        $admin = User::findOrFail($id);
        $admin->email = $request->emailadmin;

        if ($request->filled('passwordbaru')) {
            $admin->password = Hash::make($request->passwordbaru);
        }

        $admin->save();

        return redirect()->route('admin.index')->with('success', 'Admin berhasil diupdate');
    }

    // Hapus admin
    public function destroy($id)
    {
        $admin = User::findOrFail($id);
        $admin->delete();

        return redirect()->route('admin.index')->with('success', 'Admin berhasil dihapus');
    }
}
