<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Procurement;
use Barryvdh\DomPDF\Facade\Pdf;

class ProcurementReportController extends Controller
{
    // Fungsi untuk nampilin halaman menu laporan
    public function index(Request $request)
    {
        $query = Procurement::with(['user', 'supplier']);

        // Bisa ditambahin filter tanggal dari/sampai kalau lo mau
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $procurements = $query->orderBy('id', 'desc')->paginate(10)->withQueryString();

        return view('reports.procurements.index', compact('procurements'));
    }

    // Fungsi untuk ekspor PDF
    public function exportPdf(Request $request)
    {
        $query = Procurement::with(['user', 'supplier']);

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Ambil semua data sesuai filter
        $procurements = $query->orderBy('id', 'desc')->get();

        // Load tampilan PDF dari folder reports
        $pdf = Pdf::loadView('reports.procurements.pdf', compact('procurements'));
        
        $pdf->setPaper('A4', 'vertical'); // Portrait biar tabelnya nggak kepotong kalau kolomnya sedikit, tapi bentar kita cek PDF viewnya
        return $pdf->stream('Laporan_Pengadaan_IT_Luna.pdf');
    }
}