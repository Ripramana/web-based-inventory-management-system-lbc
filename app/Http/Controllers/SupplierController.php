<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::query();
        
        // Fitur Pencarian
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'LIKE', "%{$search}%")
                ->orWhere('id', 'LIKE', "%{$search}%");
        }

        $suppliers = $query->orderBy('id', 'asc')->paginate(10);

        return view('suppliers.index', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:suppliers,name',
            'address' => 'nullable|string',
            'telephone' => 'required|digits_between:10,15',
        ],
        [], //parameter pertama (kosong, pakai pesan default global)
        [
            'name' => 'Nama Supplier' //parameter ketiga (custom attribute)
        ]);

        // Logika Generate ID Custom (SUP-001) 
        $lastSupplier = Supplier::orderBy('id', 'desc')->first();
        
        if (!$lastSupplier) {
            $newId = 'SUP-001';
        } else {
            $lastIdNumber = intval(substr($lastSupplier->id, 4));
            $newIdNumber = $lastIdNumber + 1;
            $newId = 'SUP-' . str_pad($newIdNumber, 3, '0', STR_PAD_LEFT);
        }

        Supplier::create([
            'id' => $newId,
            'name' => $request->name,
            'address' => $request->address,
            'telephone' => $request->telephone,
        ]);

        return redirect()->route('suppliers.index')->with('success', 'Data Supplier berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:suppliers,name,' . $id,
            'address' => 'nullable|string',
            'telephone' => 'required|digits_between:10,15',
        ],
        [],
        [
            'name' => 'Nama Supplier'
        ]);

        $supplier = Supplier::findOrFail($id);
        
        $supplier->update([
            'name' => $request->name, 
            'address' => $request->address,
            'telephone' => $request->telephone,
        ]);

        return redirect()->route('suppliers.index')->with('success', 'Data Supplier berhasil diperbarui!');
    }

    public function destroy($id) 
    {
        $supplier = Supplier::findOrFail($id);
        if ($supplier->incomings()->exists())
            {
                return redirect()->back()->with('error', 'Gagal! Supplier ini sudah digunakan pada data Aset Masuk.');
            }

            $supplier->delete();

        return redirect()->route('suppliers.index')->with('success', 'Data Supplier berhasil dihapus!');
    }
}