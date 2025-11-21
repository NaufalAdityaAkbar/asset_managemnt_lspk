<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        return view('superadmin.dashboard');
    }

    public function indexGedung()
    {
        $admins = User::role('admin-gedung')->get();
        return view('superadmin.gedung.index', compact('admins'));
    }

    public function createGedung()
    {
        return view('superadmin.gedung.create');
    }

    public function indexAtk()
    {
        $admins = User::role('admin-atk')->get();
        return view('superadmin.atk.index', compact('admins'));
    }

    public function createAtk()
    {
        return view('superadmin.atk.create');
    }

    public function indexBmn()
    {
        $admins = User::role('admin-bmn')->get();
        return view('superadmin.bmn.index', compact('admins'));
    }

    public function createBmn()
    {
        return view('superadmin.bmn.create');
    }

    public function storeAdmin(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|string|exists:roles,name',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole($request->role);

        // Redirect based on role
        $redirectRoutes = [
            'admin-gedung' => 'superadmin.gedung.index',
            'admin-atk' => 'superadmin.atk.index',
            'admin-bmn' => 'superadmin.bmn.index',
        ];

        $route = $redirectRoutes[$request->role] ?? 'superadmin.dashboard';
        return redirect()->route($route)->with('success', 'Admin berhasil ditambahkan.');
    }
    
    public function destroyAdmin(User $user)
    {
        $user->delete();
        return back()->with('success', 'Admin berhasil dihapus.');
    }
}
