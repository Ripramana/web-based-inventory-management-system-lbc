<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('role');

        if ($request->has('search') && $request->search != ''){
            $search = $request->search;
            $query->where(function($q) use ($search){
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(10);
        $roles = Role::all();

        return view('users.index', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|string|email|max:100|unique:users,email',
            'telephone' => 'required|digits_between:10,15',
            'role_id' => 'required|exists:roles,id',
            'status' => 'required|in:aktif,tidak aktif',
            'password' => 'required|string|min:8',
        ], [
            'telephone.required' => 'Nomor telepon/WA wajib diisi.',
            'telephone.digits_between' => 'Nomor telepon harus berisi antara 10 sampai 15 angka.',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'role_id' => $request->role_id,
            'status' => $request->status,
            'password' => Hash::make($request->password), // Wajib di-encrypt!
        ]);

        return redirect()->back()->with('success', 'Pengguna baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|string|email|max:100|unique:users,email,' . $user->id,
            'telephone' => 'required|digits_between:10,15',
            'role_id' => 'required|exists:roles,id',
            'status' => 'required|in:aktif,tidak aktif',
            'password' => 'nullable|string|min:8', // Password opsional saat edit
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'role_id' => $request->role_id,
            'status' => $request->status,
        ];

        // Kalau password diisi, baru kita update password-nya
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->back()->with('success', 'Data pengguna berhasil diperbarui!');
    }

    public function destroy(int $id)
    {
        $user = User::findOrFail($id);

        // PROTEKSI: Mencegah user yang sedang login menghapus dirinya sendiri
        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'Gagal! Anda tidak bisa menghapus akun Anda sendiri yang sedang digunakan.');
        }

        $user->delete();

        return redirect()->back()->with('success', 'Pengguna berhasil dihapus!');
    }
}