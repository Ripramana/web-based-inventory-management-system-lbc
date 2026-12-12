<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        // Ambil semua data role
        $roles = Role::orderBy('created_at', 'desc')->paginate(10);
        return view('roles.index', compact('roles'));
    }

    public function store(Request $request)
    {
        // Validasi inputan biar nggak ada nama role yang kembar
        $request->validate([
            'name' => 'required|string|max:100|unique:roles,name',
            'description' => 'nullable|string'
        ]);

        Role::create($request->all());

        return redirect()->back()->with('success', 'Hak Akses / Role berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:100|unique:roles,name,' . $role->id,
            'description' => 'nullable|string'
        ]);

        $role->update($request->all());

        return redirect()->back()->with('success', 'Hak Akses / Role berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);

        // PROTEKSI DEWA: Tolak hapus kalau masih ada user yang pakai role ini
        if ($role->users()->exists()) {
            return redirect()->back()->with('error', 'Gagal! Role ini tidak bisa dihapus karena masih digunakan oleh pengguna.');
        }

        $role->delete();

        return redirect()->back()->with('success', 'Hak Akses / Role berhasil dihapus!');
    }
}