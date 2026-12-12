<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Category;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Wajib di-import untuk fitur Hapus/Upload Gambar

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $query = Asset::with(['category', 'unit']);

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'LIKE', "%{$search}%")
                ->orWhere('id', 'LIKE', "%{$search}%");
        }

        $assets = $query->orderBy('id', 'asc')->paginate(10);
        $categories = Category::orderBy('name', 'asc')->get();
        $units = Unit::orderBy('name', 'asc')->get();

        return view('assets.index', compact('assets', 'categories', 'units'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Inputan User
        $request->validate([
            'name' => 'required|string|max:100|unique:assets,name',
            'category_id' => 'required|exists:categories,id', // Harus ada di tabel kategori
            'unit_id' => 'required|exists:units,id', // Harus ada di tabel unit
            'min_stock' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Maksimal 2MB
        ], [
            'name.unique' => 'Nama aset ini sudah terdaftar di dalam basis data. Gunakan nama lain atau cek stok yang ada!',
            'image' => 'Gambar tidak boleh lebih dari 2MB.',
        ]);

        // 2. Logika Auto Generate ID (BRG-001, BRG-002, dst)
        $lastAsset = Asset::orderBy('id', 'desc')->first();
        
        if (!$lastAsset) {
            $newId = 'BRG-001';
        } else {
            $lastIdNumber = intval(substr($lastAsset->id, 4));
            $newIdNumber = $lastIdNumber + 1;
            $newId = 'BRG-' . str_pad($newIdNumber, 3, '0', STR_PAD_LEFT);
        }

        // 3. Logika Upload Gambar
        $imagePath = null; // Default kosong
        if ($request->hasFile('image')) {
            // Gambar akan disimpan ke folder storage/app/public/assets_images
            $imagePath = $request->file('image')->store('assets_images', 'public'); 
        }

        // 4. Simpan Data ke Database
        Asset::create([
            'id' => $newId,
            'name' => $request->name,
            'category_id' => $request->category_id,
            'unit_id' => $request->unit_id,
            'stock' => 0, // Stok awal selalu 0, ditambah dari menu Transaksi Masuk
            'min_stock' => $request->min_stock ?? 0,
            'description' => $request->description,
            'image' => $imagePath,
        ]);

        return redirect()->route('assets.index')->with('success', 'Aset baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:assets,name,'. $id,
            'category_id' => 'required|exists:categories,id',
            'unit_id' => 'required|exists:units,id',
            'min_stock' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'name.unique' => 'Nama aset ini sudah digunakan oleh aset lain.',
            'image' => 'Gambar tidak boleh lebih dari 2MB.',

        ]);

        $asset = Asset::findOrFail($id);
        $imagePath = $asset->image; // Default: pakai nama gambar lama

        // Kalau user upload gambar baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama dari server (kalau ada)
            if ($asset->image && Storage::disk('public')->exists($asset->image)) {
                Storage::disk('public')->delete($asset->image);
            }
            // Simpan gambar baru
            $imagePath = $request->file('image')->store('assets_images', 'public');
        }

        $asset->update([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'unit_id' => $request->unit_id,
            'min_stock' => $request->min_stock ?? 0,
            'description' => $request->description,
            'image' => $imagePath,
        ]);

        return redirect()->route('assets.index')->with('success', 'Data aset berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $asset = Asset::findOrFail($id);
        
        // Hapus gambar dari server biar storage gak penuh.
        if ($asset->image && Storage::disk('public')->exists($asset->image)) {
            Storage::disk('public')->delete($asset->image);
        }

        //Jika aset sudah pernah ada di riwayat masuk/keluar, tolak penghapusan.
        if ($asset->incomings()->exists() || $asset->outgoings()->exists()){
            return redirect()->back()->with('error', 'Aset tidak bisa dihapus karena sudah memiliki riwayat masuk dan keluar!');
        }
        
        //Kalau lolos (belum ada histori), baru boleh dihapus permanen.
        $asset->delete();

        return redirect()->route('assets.index')->with('success', 'Data aset berhasil dihapus!');
    }
    
}