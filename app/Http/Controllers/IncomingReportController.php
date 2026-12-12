<?php

namespace App\Http\Controllers;

use App\Models\AssetIncoming;
use Barryvdh\DomPDF\Facade\Pdf; 
use Illuminate\Http\Request;

class IncomingReportController extends Controller
{
    public function index(Request $request)
    {
        // 1. Panggil model Aset Masuk
        // Jangan lupa load relasi 'asset' dan 'supplier' biar query-nya enteng
        $query = AssetIncoming::with(['asset', 'supplier']);

        // 2. Logika Filter Pencarian (Search text)
        if ($request->filled('search')) {
            $search = $request->search;
            // Kita pakai whereHas karena mau nyari data di tabel relasi (tabel aset dan supplier)
            $query->whereHas('asset', function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%");
            })->orWhereHas('supplier', function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%");
            });
        }

        // 3. Logika Filter Periode (Bulan ini, Bulan lalu, Tahun ini)
        $filterPeriod = $request->input('period', 'semua'); // Defaultnya 'semua'
        
        if ($filterPeriod == 'bulan_ini') {
            $query->whereMonth('date', date('m')) 
                ->whereYear('date', date('Y'));
        } elseif ($filterPeriod == 'bulan_lalu') {
            // Mundurin 1 bulan dari sekarang
            $query->whereMonth('date', date('m', strtotime('-1 month')))
                ->whereYear('date', date('Y', strtotime('-1 month')));
        } elseif ($filterPeriod == 'tahun_ini') {
            $query->whereYear('date', date('Y'));
        } elseif ($filterPeriod == 'rentang_tanggal'){
            if ($request->filled('start_date') && $request->filled('end_date')){
                $query->whereBetween('date', [
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59'
                ]);
            }
        }

        // 4. Eksekusi Query dan urutkan dari yang terbaru
        $incomings = $query->orderBy('date', 'desc')->paginate(10);

        // Jangan lupa lempar variabel $filterPeriod ke view biar dropdown-nya gak ke-reset
        return view('reports.incoming.index', compact('incomings', 'filterPeriod'));
    }

    public function exportPdf(Request $request)
    {
        $query = AssetIncoming::with(['asset', 'supplier']);

        // 1. Logika Filter Pencarian
        if ($request->filled('search')){
            $search = $request->search;
            $query->whereHas('asset', function($q) use ($search){
                $q->where('name', 'LIKE', "%{$search}%");
            })->orWhereHas('supplier', function($q) use ($search){
                $q->where('name', 'LIKE', "%{$search}%");
            });
        }

        // 2. Logika Filter Periode
        $filterPeriod = $request->input('period', 'semua');
        $periodLabel = 'Semua Waktu'; //Default label di PDF

        if ($filterPeriod == 'bulan_ini'){
            $query->whereMonth('date', date('m'))
                ->whereYear('date', date('Y'));
            $periodLabel = 'Bulan Ini (' . date('F Y') . ')';
        } elseif ($filterPeriod == 'bulan_lalu'){
            $query->whereMonth('date', date('m', strtotime('-1 month')))
                ->whereYear('date', date('Y', strtotime('-1 month')));
            $periodLabel = 'Bulan Lalu (' . date('F Y', strtotime('-1 month')) . ')';
        } elseif ($filterPeriod == 'tahun_ini'){
            $query->whereYear('date', date('Y'));
            $periodLabel = 'Tahun ' . date('Y');
        } elseif ($filterPeriod == 'rentang_tanggal'){
            if ($request->filled('start_date') && $request->filled('end_date')){
                $query->whereBetween('date', [$request->start_date, $request->end_date]);
                $periodLabel = \Carbon\Carbon::parse($request->start_date)->format('d M Y') . ' s/d ' . \Carbon\Carbon::parse($request->end_date)->format('d M Y');
            }
        }

        // 3. Eksekusi query
        $incomings = $query->orderBy('date', 'desc')->get();

        // 4. Generate PDF
        $pdf = Pdf::loadView('reports.incoming.pdf', compact('incomings', 'periodLabel'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream('Laporan_Aset_Masuk_'.date('Ymd').' .pdf');
    }
}
