<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok Aset IT</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #018F8F;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            color: #111;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0 0; 
            font-size: 12px;
            color: #555;
        }
        .info {
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px 10px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
            color: #111;
            font-weight: bold;
            text-transform: uppercase; 
            font-size: 11px;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .status-habis { color: #dc2626; font-weight: bold; }
        .status-min { color: #d97706; font-weight: bold; }
        .status-aman { color: #16a34a; font-weight: bold; }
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
                <td style="border: none; padding: 0;"><strong>Jenis Laporan:</strong> Laporan Stok Gudang</td>
                <td style="border: none; padding: 0;" class="text-right"><strong>Tanggal Cetak:</strong> {{ \Carbon\Carbon::now()->format('d F Y') }}</td>
            </tr>
            <tr>
                <td style="border: none; padding: 0;"><strong>Filter Kategori:</strong> 
                    @if(request('filter') == 'habis') Stok Habis (0) 
                    @elseif(request('filter') == 'minimum') Stok Minimum / Kritis
                    @else Semua Data Aset 
                    @endif
                </td>
                <td style="border: none; padding: 0;" class="text-right"><strong>Dicetak Oleh:</strong> Admin IT</td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 15%;">ID Aset</th>
                <th style="width: 40%;">Nama Aset</th>
                <th style="width: 20%;" class="text-center">Jumlah Stok</th>
                <th style="width: 20%;" class="text-center">Kondisi / Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($assets as $index => $asset)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $asset->id }}</td>
                <td>{{ $asset->name }}</td>
                <td class="text-center" style="font-size: 14px; font-weight: bold;">{{ $asset->stock }}</td>
                <td class="text-center">
                    @if($asset->stock <= 0)
                        <span class="status-habis">Habis</span>
                    @elseif($asset->stock <= $asset->min_stock)
                        <span class="status-min">Minimum</span>
                    @else
                        <span class="status-aman">Aman</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>