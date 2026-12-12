<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asset;
use App\Models\Supplier;
use App\Models\AssetIncoming;
use Exception;
use Illuminate\Support\Facades\DB;


class AssetIncomingController extends Controller 
{
    public function index(){
        //Tarik data transaksi beserta relasi aset dan supplier-nya.
        $incomings = AssetIncoming::with(['asset', 'supplier'])->orderBy('id', 'desc')->paginate(10);

        //Tarik data untuk mengisi dropdown di form tambah aset masuk.
        $assets = Asset::orderBy('name', 'asc')->get();
        $suppliers = Supplier::orderBy('name', 'asc')->get();

        return view('asset_incomings.index', compact('incomings', 'assets', 'suppliers'));
    }

    public function store(Request $request){
        $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'date' => 'required|date',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try{
            //1. Simpan data transaksi masuk.
            AssetIncoming::create([
                'asset_id' => $request->asset_id,
                'supplier_id' => $request->supplier_id,
                'date' => $request->date,
                'quantity' => $request->quantity,
                'notes' => $request->notes,
            ]);

            //Tambah stok di tabel assets secara otomatis.
            Asset::where('id', $request->asset_id)->increment('stock', $request->quantity);

            DB::commit();
            return redirect()->route('asset_incomings.index')->with('success', 'Data aset masuk berhasil dicatat, stok sudah bertambah!');

        }catch (\Exception $e){
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id){
        DB::beginTransaction();
        try{
            $incoming = AssetIncoming::findOrFail($id);

            //Logika jika transaksi dibatalkan/dihapus, stoknya harus dikurangi lagi.
            Asset::where('id', $incoming->asset_id)->decrement('stock', $incoming->quantity);

            //Lalu hapus transaksinya
            $incoming->delete();

            DB::commit();
            return redirect()->route('asset_incomings.index')->with('success', 'Transaksi berhasil dihapus, stok telah disesuaikan lagi!');

        }catch (Exception $e){
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
