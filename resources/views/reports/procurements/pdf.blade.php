<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengadaan Barang IT</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #018F8F; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 20px; color: #111; text-transform: uppercase; font-weight: bold; }
        .header p { margin: 5px 0 0 0; font-size: 11px; color: #555; }
        .info { margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; vertical-align: top;}
        th { background-color: #f4f4f4; color: #111; font-weight: bold; text-transform: uppercase; font-size: 10px; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .status-menunggu { color: #d97706; font-weight: bold; }
        .status-diproses { color: #2563eb; font-weight: bold; }
        .status-selesai { color: #16a34a; font-weight: bold; }
        .status-dibatalkan { color: #dc2626; font-weight: bold; }
    </style>
</head>
<body>

    <table style="width: 100%; border-bottom: 2px solid #435c5c; padding-bottom: 10px; margin-bottom: 20px;">
        <tr>
            <td style="width: 20%; text-align: center; border: none; padding: 10px;">
                <img src="{{ public_path('images/logo_luna_biru.svg') }}" alt="Logo Luna" style="max-width: 83px; height: auto;">
            </td>
            <td style="width: 80%; text-align: center; border: none; padding: 0;">
                <h1 style="margin: 0; font-size: 22px; color: #111; text-transform: uppercase; font-weight: bold;">LUNA BEACH CLUB BALI</h1>
                <p style="margin: 5px 0 0 0; font-size: 13px; color: #333; font-weight: bold;">SISTEM INFORMASI MANAJEMEN INVENTARIS ASET</p>
                <p style="margin: 2px 0 0 0; font-size: 11px; color: #666;">Departemen IT Operasional</p>
                <p style="margin: 2px 0 0 0; font-size: 10px; color: #777;">Alamat: Jl. Pantai Nyanyi, Beraban, Kecamatan Kediri, Kabupaten Tabanan, Bali.</p>
            </td>
            <td style="width: 20%; text-align: center; border: none; padding: 10px;">
                <img src="{{ public_path('images/logo_it_department.png') }}" alt="Logo Departemen IT" style="max-width: 83px; height: auto;">
            </td>
        </tr>
    </table>

    <div class="info">
        <table style="border: none; width: 100%; margin-top: 0;">
            <tr>
                <td style="border: none; padding: 0;"><strong>Jenis Laporan:</strong> Laporan Logbook Pengadaan IT</td>
                <td style="border: none; padding: 0;" class="text-right"><strong>Tanggal Cetak:</strong> {{ \Carbon\Carbon::now()->format('d F Y') }}</td>
            </tr>
            <tr>
                <td style="border: none; padding: 0;"><strong>Filter Status:</strong> 
                    @if(request('status')) {{ request('status') }} @else Semua Status Pengajuan @endif
                </td>
                <td style="border: none; padding: 0;" class="text-right"><strong>Dicetak Oleh:</strong> {{ auth()->user()->name ?? 'Admin IT' }}</td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 3%;" class="text-center">No</th>
                <th style="width: 9%;">Tanggal</th>
                <th style="width: 14%;">Nama Barang</th>
                <th style="width: 12%;">Supplier</th>
                <th style="width: 5%;" class="text-center">Qty</th>
                <th style="width: 32%;">Spesifikasi / Kebutuhan</th>
                <th style="width: 15%;">Diajukan Oleh</th>
                <th style="width: 10%;" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($procurements as $index => $proc)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $proc->created_at->format('d/m/Y') }}<br><small style="color:#777;">{{ $proc->created_at->format('H:i') }}</small></td>
                <td><strong>{{ $proc->item_name }}</strong></td>
                <td>{{ $proc->supplier->name ?? '-' }}</td>
                <td class="text-center" style="font-size: 13px; font-weight: bold;">{{ $proc->quantity }}</td>
                <td>
                    @if($proc->specifications) {{ $proc->specifications }} @else <i>-</i> @endif
                    @if($proc->notes) <br><br><i style="color:#666;">Catatan: {{ $proc->notes }}</i> @endif
                </td>
                <td>{{ $proc->user->name ?? 'Unknown' }}</td>
                <td class="text-center">
                    @if($proc->status == 'Menunggu') <span class="status-menunggu">Menunggu</span>
                    @elseif($proc->status == 'Diproses') <span class="status-diproses">Diproses</span>
                    @elseif($proc->status == 'Selesai') <span class="status-selesai">Selesai</span>
                    @else <span class="status-dibatalkan">Dibatalkan</span>
                    @endif
                </td>
            </tr>
            @endforeach
            
            @if($procurements->isEmpty())
            <tr>
                <td colspan="8" class="text-center" style="padding: 20px;">Tidak ada data logbook pengadaan.</td>
            </tr>
            @endif
        </tbody>
    </table>

</body>
</html>