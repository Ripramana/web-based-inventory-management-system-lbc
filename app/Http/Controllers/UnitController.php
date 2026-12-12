<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Unit;

class UnitController extends Controller
{
    public function index(Request $request)
    {
        $query = Unit::query();

        if ($request->has('search')){
            $search = $request->search;
            $query->where('name', 'LIKE', "%{$search}%")
                ->orWhere('id', 'LIKE', "%{$search}");
            }
        
        $units = $query->orderBy('id', 'asc')->paginate(10);

        return view('units.index', compact('units'));
    }

    public function store(Request $request){
        $request->validate([
            'name'=>'required|string|max:100|unique:units,name',
        ]);

        $lastUnit = Unit::orderBy('id', 'desc')->first();

        if (!$lastUnit){
            $newId = 'SAT-001';
        } else {
            $lastIdNumber = intval(substr($lastUnit->id, 4));
            $newIdNumber = $lastIdNumber + 1;
            $newId = 'SAT-' . str_pad($newIdNumber, 3, '0', STR_PAD_LEFT);
        }

        Unit::create([
            'id'=>$newId,
            'name'=>$request->name,
        ]);

        return redirect()->route('units.index')->with('success', 'Satuan berhasil ditambahkan!');
    }

    public function update(Request $request, $id){
        $request->validate([
            'name'=>'required|string|max:100|unique:units,name,' . $id,
        ]);

        $unit = Unit::findOrFail($id);

        $unit->update([
            'name'=>$request->name,
        ]);

        return redirect()->route('units.index')->with('success', 'Satuan berhasil diperbarui!');
    }

    public function destroy($id){
        $unit = Unit::findOrFail($id);
        if ($unit->assets()->exists())
            {
                return redirect()->back()->with('error', 'Gagal! Satuan ini sedang digunakan oleh data Aset.');
            }
            $unit->delete();

        return redirect()->route('units.index')->with('success', 'Satuan berhasil dihapus!');
    }
}
