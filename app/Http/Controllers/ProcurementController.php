<?php

namespace App\Http\Controllers;

use App\Models\Procurement;
use App\Models\Supplier; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProcurementController extends Controller
{
    public function index(Request $request)
    {
        // Tambahin 'supplier' di dalam with()
        $query = Procurement::with(['user', 'supplier'])->latest();

        if ($request->filled('search')) {
            $query->where('item_name', 'like', '%' . $request->search . '%')
                ->orWhere('specifications', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $procurements = $query->paginate(10);
        
        // Ambil semua data supplier buat dikirim ke dropdown form
        $suppliers = Supplier::orderBy('name', 'asc')->get();

        return view('procurements.index', compact('procurements', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_name' => 'required|string|max:255',
            'supplier_id' => 'required|exists:suppliers,id', 
            'quantity' => 'required|integer|min:1',
            'specifications' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        Procurement::create([
            'user_id' => Auth::id(),
            'item_name' => $request->item_name,
            'supplier_id' => $request->supplier_id, 
            'quantity' => $request->quantity,
            'specifications' => $request->specifications,
            'notes' => $request->notes,
            'status' => 'Menunggu',
        ]);

        return redirect()->route('procurements.index')->with('success', 'Pengajuan berhasil dibuat.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'item_name' => 'required|string|max:255',
            'supplier_id' => 'required|exists:suppliers,id', 
            'quantity' => 'required|integer|min:1',
            'status' => 'required|string|in:Menunggu,Diproses,Selesai,Dibatalkan',
            'specifications' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $procurement = Procurement::findOrFail($id);
        
        $procurement->update([
            'item_name' => $request->item_name,
            'supplier_id' => $request->supplier_id,
            'quantity' => $request->quantity,
            'status' => $request->status,
            'specifications' => $request->specifications,
            'notes' => $request->notes,
        ]);

        return redirect()->route('procurements.index')->with('success', 'Logbook berhasil diupdate.');
    }
    
    public function destroy($id)
    {
        $procurement = Procurement::findOrFail($id);
        $procurement->delete();
        return redirect()->route('procurements.index')->with('success', 'Logbook berhasil dihapus.');
    }
}