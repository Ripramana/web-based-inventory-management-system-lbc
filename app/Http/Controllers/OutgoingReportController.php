<?php

namespace App\Http\Controllers;

use App\Models\AssetOutgoing;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class OutgoingReportController extends Controller
{
    public function index(Request $request)
    {
        //Memuat relasi aset dan lokasi untuk efisiensi query.
        $query = AssetOutgoing::with(['asset', 'location']);

        //1. Logika pencarian (berdasarkan Nama Aset, ID, atau S/N).
        if ($request->filled('search')){
            $search = $request->search;
            $query->where(function($q) use ($search){
                $q->where('serial_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('asset', function($subQty) use ($search){
                        $subQty->where('name', 'LIKE', "%{$search}%")
                                ->orWhere('id', 'LIKE', "%{$search}%");
                    });
            });
        }

        // 2. Logika filter periode
        $filterPeriod = $request->input('period', 'semua');

        if ($filterPeriod == 'bulan_ini'){
            $query->whereMonth('date', date('m'))->whereYear('date', date('Y'));
        } elseif ($filterPeriod == 'bulan_lalu'){
            $query->whereMonth('date', date('m', strtotime('-1 month')))
                    ->whereYear('date', date('Y', strtotime('-1 month')));
        } elseif ($filterPeriod == 'tahun_ini'){
            $query->whereYear('date', date('Y'));
        } elseif ($filterPeriod == 'rentang_tanggal'){
            if($request->filled('start_date') && $request->filled('end_date')){
                $query->whereBetween('date', [$request->start_date, $request->end_date]);
            }
        }

        $outgoings = $query->orderBy('date', 'desc')->paginate(10);

        return view('reports.outgoing.index', compact('outgoings', 'filterPeriod'));
    }

    public function exportPdf(Request $request)
    {
        $query = AssetOutgoing::with(['asset', 'location']);

        //Logika filter yang sama dengan fungsi index
        if ($request->filled('search')){
            $search = $request->search;
            $query->where(function($q) use ($search){
                $q->where('serial_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('asset', function($subQty) use ($search){
                        $subQty->where('name', 'LIKE', "%{$search}%");
                });
            });
        }

        $filterPeriod = $request->input('period', 'semua');
        $periodLabel = 'Semua Waktu';

        if ($filterPeriod == 'bulan_ini'){
            $query->whereMonth('date', date('m'))->whereYear('date', date('Y'));
            $periodLabel = 'Bulan Ini (' . date('F Y') . ')';
        } elseif ($filterPeriod == 'bulan_lalu'){
            $query->whereMonth('date', date('m', strtotime('-1 month')))->whereYear('date', date('Y', strtotime('-1 month')));
            $periodLabel = 'Bulan Lalu (' . date('F Y', strtotime('-1 month')) . ')';
        } elseif ($filterPeriod == 'tahun_ini') {
            $query->whereYear('date', date('Y'));
            $periodLabel = 'Tahun ' . date('Y');
        } elseif ($filterPeriod == 'rentang_tanggal'){
            if ($request->filled('start_date') && $request->filled('end_date')){
                $query->whereBetween('date', [$request->start_date, $request->end_date]);
                $periodLabel = \Carbon\Carbon::parse($request->start_date)->format('d M Y') . ' s/d ' . \Carbon\Carbon::parse($request->end_date)->format('d M Y');
            }
        }

        $outgoings = $query->orderBy('date', 'desc')->get();

        $pdf = Pdf::loadView('reports.outgoing.pdf', compact('outgoings', 'periodLabel'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream('Laporan_Aset_Keluar_'.date('Ymd').'.pdf');
    }
}
