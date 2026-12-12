<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asset;
use Barryvdh\DomPDF\Facade\Pdf;

class StockReportController extends Controller
{
    public function index(Request $request){
        $query = Asset::query();

        //Logika search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('id', 'like', "%{$search}%");
            });
        }

        //Logika Filter.
        if ($request->filter == 'habis'){
            $query->where('stock', '<=', 0);
        } elseif ($request->filter == 'minimum'){
            $query->where('stock', '>', 0)->whereColumn('stock', '<=', 'min_stock');
        }

        //Ambil datanya dan urutkan sesuai abjad.
        $assets = $query->orderBy('name', 'asc')->get();

        return view('reports.stock.index', compact('assets')); 
    }

    public function exportPdf(Request $request){
        $query = Asset::query(); 

        //Logika search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('id', 'like', "%{$search}%");
            });
        }

        //Logika filter untuk di PDF
        if($request->filter == 'habis'){
            $query->where('stock', '<=', 0);
        } elseif ($request->filter == 'minimum'){
            $query->where('stock', '>', 0)->whereColumn('stock', '<=', 'min_stock');
        }

        $assets = $query->orderBy('name', 'asc')->get();

        //Lempar datanya ke cetakan PDF
        $pdf = Pdf::loadView('reports.stock.pdf', compact('assets'));

        //Atur ukuran kertas (A4, Potrait)
        $pdf->setPaper('A4', 'potrait');

        //Download otomatis dengan nama file yang ada tanggalnya.
        return $pdf->stream('Laporan_Stok_Aset_IT_LUNA_' . date('Y-m-d') . '.pdf');
    }
}