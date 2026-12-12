<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetOutgoing;
use App\Models\AssetHistory;
use Illuminate\Http\Request;

class AssetHistoryController extends Controller
{
    public function index(Request $request)
    {
        $sn = $request->query('sn');
        
        $asset = null;
        $outgoing = null;
        $firstOutgoing = null; 
        $histories = collect();
        $locations = collect();
        $timeline = collect();

        if ($sn) {
            // 1. CARI SEMUA SIKLUS MUTASI KELUAR BERDASARKAN S/N
            $allOutgoings = AssetOutgoing::withTrashed()->with('user')->where('serial_number', $sn)->orderBy('id', 'asc')->get();
            
            if ($allOutgoings->isNotEmpty()) {
                // 2A. Ambil siklus pertama untuk kotak Biru
                $firstOutgoing = $allOutgoings->first();

                // 2B. Ambil siklus terakhir untuk kotak Hijau
                $outgoing = $allOutgoings->sortByDesc('id')->first();
                
                // 3. Tarik data Aset Global
                $asset = Asset::find($outgoing->asset_id);
                
                // 4. Kumpulkan semua ID Mutasi
                $outgoingIds = $allOutgoings->pluck('id');
                
                // 5. Tarik semua jejak rekam perubahan histori murni
                $histories = AssetHistory::with('user')
                    ->whereIn('asset_out_goings_id', $outgoingIds)
                    ->get();

                // Gabungan Timeline (HISTORI + REDISTRIBUSI)
                $timeline = collect();

                // A. Masukkan semua data dari asset_histories
                foreach($histories as $h) {
                    $timeline->push([
                        'is_history' => true,
                        'time' => $h->created_at,
                        'data' => $h
                    ]);
                }

                // B. Masukkan data Aset Keluar (kecuali yang pertama) sebagai "Redistribusi"
                foreach($allOutgoings as $out) {
                    if ($out->id == $firstOutgoing->id) continue; 
                    
                    $timeline->push([
                        'is_history' => false, // Menandakan ini bukan histori biasa, tapi input aset keluar baru
                        'time' => $out->created_at,
                        'data' => $out
                    ]);
                }

                // C. Urutkan seluruh kejadian berdasarkan waktu (dari terlama ke terbaru)
                $timeline = $timeline->sortBy('time');
                // =========================================================

                $locations = \App\Models\Location::pluck('name', 'id');
            }
        }

        return view('asset_histories.index', compact('sn', 'asset', 'firstOutgoing', 'outgoing', 'timeline', 'locations', 'histories'));
    }
}