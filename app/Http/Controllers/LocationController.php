<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index(Request $request)
    {
        $query = Location::with('outgoings');
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'LIKE', "%{$search}%")
                ->orWhere('id', 'LIKE', "%{$search}%");
        }

        $locations = $query->orderBy('id', 'asc')->paginate(10);

        return view('locations.index', compact('locations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:locations,name',
            'description' => 'nullable|string',
        ]);

        $lastLocation = Location::orderBy('id', 'desc')->first();
        
        if (!$lastLocation) {
            $newId = 'LOK-001';
        } else {
            $lastIdNumber = intval(substr($lastLocation->id, 4));
            $newIdNumber = $lastIdNumber + 1;
            $newId = 'LOK-' . str_pad($newIdNumber, 3, '0', STR_PAD_LEFT);
        }

        Location::create([
            'id' => $newId,
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('locations.index')->with('success', 'Lokasi berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:locations,name,' . $id,
            'description' => 'nullable|string',
        ]);

        $location = Location::findOrFail($id);
        
        $location->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('locations.index')->with('success', 'Lokasi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $location = Location::findOrFail($id);
        if ($location->outgoings()->exists())
            {
                return redirect()->back()->with('error', 'Gagal! Lokasi ini sudah digunakan oleh aset di transaksi keluar.');
            }

            $location->delete();

        return redirect()->route('locations.index')->with('success', 'Lokasi berhasil dihapus!');
    }
}