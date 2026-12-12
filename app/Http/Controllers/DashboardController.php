<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetOutgoing;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 

class DashboardController extends Controller
{
    public function index()
    {
        // 1. HITUNG KEPINGAN ANGKA UNTUK CARD 
        $totalBaik        = AssetOutgoing::where('condition', 'Baik')->count();
        $totalMaintenance = AssetOutgoing::where('condition', 'Pemeliharaan')->count();
        $totalRusak       = AssetOutgoing::where('condition', 'Rusak')->count();
        $totalUser        = User::count();

        // 2. LOGIC DETEKSI STOK TIPIS 
        $lowStockAssets = Asset::whereColumn('stock', '<=', 'min_stock')
                            ->orderBy('stock', 'asc')
                            ->get();

        // 3. AMBIL 5 AKTIVITAS MUTASI TERBARU
        $recentActivities = AssetOutgoing::with(['asset', 'location'])
                                        ->latest()
                                        ->take(5)
                                        ->get();

        // 4. DATA UNTUK GRAFIK (CHART)
        // A. Data Grafik Lingkaran (Kesehatan Aset)
        $chartKondisi = [$totalBaik, $totalMaintenance, $totalRusak];

        // B. Data Grafik Batang (Top 5 Lokasi)
        $topLocations = AssetOutgoing::select('location_id', DB::raw('count(*) as total'))
            ->with('location')
            ->groupBy('location_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // Pecah array buat sumbu X (Nama Lokasi) dan sumbu Y (Total Barang)
        $locationNames = [];
        $locationTotals = [];
        foreach ($topLocations as $loc) {
            $locationNames[] = $loc->location ? $loc->location->name : 'Unknown';
            $locationTotals[] = $loc->total;
        }

        $today = Carbon::now()->format('Y-m-d');
        $nextWeek = Carbon::now()->addDays(7)->format('Y-m-d');

        $upcomingMaintenances = AssetOutgoing::with(['asset', 'location'])
            ->whereNotNull('next_maintenance_date')
            ->whereBetween('next_maintenance_date', [$today, $nextWeek])
            ->orderBy('next_maintenance_date', 'asc')
            ->get();

        return view('dashboard', compact(
            'totalBaik', 'totalMaintenance', 'totalRusak', 'totalUser', 
            'lowStockAssets', 'recentActivities', 
            'chartKondisi', 'locationNames', 'locationTotals', 'upcomingMaintenances'
        ));
    }
}