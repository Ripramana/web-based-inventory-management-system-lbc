<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Location;
use App\Models\AssetHistory;
use App\Models\AssetOutgoing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AssetOutgoingController extends Controller
{
    public function index(Request $request)
    {
        $query = AssetOutgoing::with(['asset', 'location']);

        // 1. Fitur Search (Cari berdasarkan Nama Aset, ID Aset, atau SN)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('asset', function($qAsset) use ($search) {
                    $qAsset->where('name', 'like', "%{$search}%")
                        ->orWhere('id', 'like', "%{$search}%");
                })->orWhere('serial_number', 'like', "%{$search}%");
            });
        }

        // 2. Fitur Filter Kondisi
        if ($request->has('condition') && $request->condition != '') {
            $query->where('condition', $request->condition);
        }

        // 3. Fitur Filter Lokasi
        if ($request->has('location_id') && $request->location_id != '') {
            $query->where('location_id', $request->location_id);
        }

        $outgoings = $query->orderBy('id', 'desc')->paginate(10)->withQueryString();
        $assets = Asset::orderBy('name', 'asc')->get();
        $locations = Location::orderBy('name', 'asc')->get();

        return view('asset_outgoings.index', compact('outgoings', 'assets', 'locations'));
    }

    // Fungsi Store
public function store(Request $request)
    {
        $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'location_id' => 'required|exists:locations,id',
            'date' => 'required|date',
            'quantity' => 'required|integer|min:1',
            'condition' => 'required|in:Baik,Rusak,Pemeliharaan',
            'notes' => 'nullable|string',
            'next_maintenance_date' => 'nullable|date',
            // 👇 LOGIKA STORE: Cek unik, TAPI abaikan S/N yang udah dikembalikan (soft deleted)
            'serial_number' => [
                'required', 
                'string', 
                'max:30', 
                Rule::unique('asset_out_goings', 'serial_number')->whereNull('deleted_at')
            ],
        ]);

        // Cek stok dulu jangan sampai minus.
        $asset = Asset::find($request->asset_id);
        if ($asset->stock < $request->quantity) {
            return back()->with('error', 'Stok tidak mencukupi! Sisa stok ' . $asset->name . ' saat ini: ' . $asset->stock);
        }

        DB::beginTransaction();
        try {
            // 1. Catat transaksi keluar
            AssetOutgoing::create([
                'asset_id' => $request->asset_id,
                'location_id' => $request->location_id,
                'date' => $request->date,
                'quantity' => $request->quantity,
                'serial_number' => $request->serial_number,
                'condition' => $request->condition,
                'notes' => $request->notes,
                'next_maintenance_date' => $request->next_maintenance_date,
            ]);

            // 2. Kurangi stok di tabel aset
            $asset->decrement('stock', $request->quantity);

            DB::commit();
            return redirect()->route('asset_outgoings.index')->with('success', 'Aset Keluar berhasil dicatat dan stok gudang berkurang!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // Fungsi Update
    public function update(Request $request, $id)
    {
        $request->validate([
            'location_id' => 'required|exists:locations,id',
            'date' => 'required|date',
            'condition' => 'required|in:Baik,Rusak,Pemeliharaan',
            'notes' => 'nullable|string',
            'next_maintenance_date' => 'nullable|date',
            // Cek unik, abaikan S/N yang udah dikembalikan, DAN abaikan S/N milik dia sendiri biar gak error pas disave
            'serial_number' => [
                'required', 
                'string', 
                'max:30', 
                Rule::unique('asset_out_goings', 'serial_number')
                    ->ignore($id)
                    ->whereNull('deleted_at')
            ],
        ]);

        $outgoing = AssetOutgoing::findOrFail($id);

        // 1. MASUKKAN SEMUA KOLOM YANG BISA DIEDIT DARI MODAL KE SINI
        $outgoing->fill([
            'location_id'   => $request->location_id, 
            'condition'     => $request->condition,
            'notes'         => $request->notes, 
            'date'          => $request->date,
            'serial_number' => $request->serial_number,
            'next_maintenance_date' => $request->next_maintenance_date,
        ]);

        // 2. MESIN DETEKTIF LARAVEL: Cek apakah beneran ada perubahan?
        if ($outgoing->isDirty()) {
            
            $oldValues = [];
            $newValues = [];

            // 3. Loop khusus mengambil kolom yang BERUBAH SAJA
            foreach ($outgoing->getDirty() as $attribute => $newValue) {
                $oldValues[$attribute] = $outgoing->getOriginal($attribute);
                $newValues[$attribute] = $newValue;
            }

            // 4. Simpan perubahan ke tabel utama (asset_outgoings)
            $outgoing->save();

            // 5. Simpan rekam jejaknya ke tabel histori
            AssetHistory::create([
                'asset_out_goings_id' => $outgoing->id,
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'old_values' => $oldValues,
                'new_values' => $newValues,
            ]);
        } else {
            // Kalau user klik simpan tapi nggak ngubah apa-apa
            return redirect()->back()->with('info', 'Tidak ada perubahan data yang dilakukan.');
        }
        
        return redirect()->route('asset_outgoings.index')->with('success', 'Data berhasil diperbarui dan rekam jejak tercatat!');
    }

    // Fungsi Destroy
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $outgoing = AssetOutgoing::findOrFail($id);
            
            // Kalau transaksi dibatalkan, stok barangnya dibalikin lagi ke master aset
            Asset::where('id', $outgoing->asset_id)->increment('stock', $outgoing->quantity);
            
            $outgoing->delete();

            DB::commit();
            return redirect()->route('asset_outgoings.index')->with('success', 'Transaksi dibatalkan. Stok telah dikembalikan ke gudang!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}