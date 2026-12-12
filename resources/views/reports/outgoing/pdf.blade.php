<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Aset Keluar IT</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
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
            vertical-align: top;
        }
        th {
            background-color: #f4f4f4;
            color: #111;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .qty-text { font-weight: bold; font-size: 12px; color: #333; }
        .condition-text { font-size: 10px; color: #666; font-style: italic; }
        .asset-id { color: #018F8F; font-weight: bold; }
        .notes { font-size: 10px; color: #555; }
        .location-badge { font-weight: bold; color: #1e3a8a; }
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
                <img src="{{ public_path('images/logo_it_department.png') }}" alt="Logo IT" style="max-width: 83px; height: auto;">
            </td>
        </tr>
    </table>

    <div style="margin-bottom: 15px;">
        <table style="border: none; width: 100%; margin-top: 0;">
            <tr>
                <td style="border: none; padding: 0;"><strong>Jenis Laporan:</strong> Laporan Mutasi Aset Keluar</td>
                <td style="border: none; padding: 0;" class="text-right"><strong>Tanggal Cetak:</strong> {{ \Carbon\Carbon::now()->format('d F Y') }}</td>
            </tr>
            <tr>
                <td style="border: none; padding: 0;"><strong>Periode Laporan:</strong> {{ $periodLabel }}</td>
                <td style="border: none; padding: 0;" class="text-right"><strong>Dicetak Oleh:</strong> Admin IT</td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 23%;">Aset (ID & Nama)</th>
                <th style="width: 15%;">Serial Number</th>
                <th style="width: 15%;">Lokasi Tujuan</th>
                <th style="width: 13%;" class="text-center">Jml & Kondisi</th>
                <th style="width: 17%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($outgoings as $index => $outgoing)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($outgoing->date)->format('d M Y') }}</td>
                <td>
                    <span class="asset-id">{{ $outgoing->asset->id }}</span><br>
                    {{ $outgoing->asset->name }}
                </td>
                <td style="font-family: monospace; font-size: 11px;">{{ $outgoing->serial_number ?? '-' }}</td>
                <td class="location-badge">{{ $outgoing->location->name ?? '-' }}</td>
                <td class="text-center">
                    <span class="qty-text">{{ $outgoing->quantity }} Unit</span><br>
                    <span class="condition-text">({{ $outgoing->condition ?? 'Baik' }})</span>
                </td>
                <td class="notes">{{ $outgoing->notes ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center" style="padding: 20px;">Tidak ada riwayat aset keluar pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>