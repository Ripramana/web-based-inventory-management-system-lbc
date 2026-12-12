<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        // Logika Search
        $query = Category::query();
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('id', 'LIKE', "%{$search}%");
        }

        // Ambil data dengan pagination (10 per halaman) & hitung jumlah aset
        $categories = $query->orderBy('id', 'asc')->paginate(10);

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
        ]);

        // Logika auto generate ID (KAT-001, KAT-002, dst)
        $lastCategory = Category::orderBy('id', 'desc')->first();
        
        if (!$lastCategory) {
            $newId = 'KAT-001';
        } else {
            // Ambil angka terakhir, misal KAT-005 -> ambil 005
            $lastIdNumber = intval(substr($lastCategory->id, 4));
            $newIdNumber = $lastIdNumber + 1;
            // Format ulang jadi KAT-006
            $newId = 'KAT-' . str_pad($newIdNumber, 3, '0', STR_PAD_LEFT);
        }

        Category::create([
            'id' => $newId,
            'name' => $request->name,
        ]);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function update(Request $request, $id){
        $request->validate([
            'name'=>'required|string|max:100|unique:categories,name,'.$id,
        ]);

        $category = Category::findOrFail($id);

        $category->update([
            'name'=> $request->name,
        ]);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        if ($category->assets()->exists()){
            return redirect()->back()->with('error', 'Gagal! Kategori ini sedang digunakan oleh data Aset.');
        }
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus!');
    }
}