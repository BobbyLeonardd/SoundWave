<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminUserController extends Controller
{
    // tampilin list user
    public function index()
    {
        // cuman super admin yang boleh ngakses ini
        if(auth()->user()->role !== 'super_admin') {
            // kalo bukan, tendang aja pake error 403
            abort(403, 'Unauthorized action.');
        }

        // ambil yg rolenya customer aja
        $users = User::where('role', 'customer')->latest()->get();
        return view('admin.users.index', compact('users'));
    }

    // hapus user
    public function destroy($id)
    {
        // cek lagi pas mau hapus, yg bisa cuma super admin
        if(auth()->user()->role !== 'super_admin') {
            abort(403, 'Aksi Ditolak! Hanya Super Admin yang boleh menghapus user.');
        }

        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'User berhasil dihapus!');
    }
}