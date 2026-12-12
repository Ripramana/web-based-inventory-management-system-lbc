<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pelacakan Histori Aset (Audit Trail)') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-md rounded-2xl border border-gray-100 p-8 mb-6 text-center">
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Lacak Perjalanan Aset</h3>
                <p class="text-gray-500 mb-6">Masukkan Serial Number (S/N) perangkat untuk melihat rekam jejak distribusinya.</p>
                
                <form action="{{ route('histori.index') }}" method="GET" class="max-w-2xl mx-auto flex gap-3">
                    <input type="text" name="sn" value="{{ $sn }}" placeholder="Contoh: KJHT341092" class="bg-gray-50 border border-gray-300 text-gray-900 text-lg rounded-xl focus:ring-[#018F8F] focus:border-[#018F8F] block w-full p-4 shadow-sm font-mono uppercase" required>
                    <button type="submit" class="bg-[#018F8F] hover:bg-[#016F6F] text-white font-bold py-4 px-8 rounded-xl shadow-md transition-all">
                        Lacak
                    </button>
                </form>
            </div>

            @if($sn)
                @if(!$asset)
                    <div class="bg-red-50 border border-red-200 text-red-700 p-6 rounded-2xl text-center shadow-sm">
                        <p class="text-lg font-bold">Aset Tidak Ditemukan!</p>
                        <p class="text-sm mt-1">Periksa kembali Serial Number (S/N) <b>{{ $sn }}</b>. Pastikan sudah terdaftar di sistem.</p>
                    </div>
                @elseif(!$outgoing)
                    <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 p-6 rounded-2xl text-center shadow-sm">
                        <p class="text-lg font-bold">Aset Belum Didistribusikan!</p>
                        <p class="text-sm mt-1">Aset dengan S/N <b>{{ $sn }}</b> saat ini masih berada di dalam gudang utama dan belum memiliki histori keluar.</p>
                    </div>
                @else
                    <div class="bg-white shadow-md rounded-2xl border border-gray-100 p-8">
                        <div class="mb-8 border-b border-gray-100 pb-4">
                            <h4 class="text-xl font-bold text-gray-800">Nama Aset: {{ $asset->name }}</h4>
                            <p class="text-sm text-gray-500 font-mono">Serial Number: {{ $sn }}</p>
                        </div>

                        <div class="relative border-l-2 border-gray-200 ml-4">
                            
                            {{-- KOTAK BIRU: DISTRIBUSI PERTAMA --}}
                    <div class="mb-10 ml-8">
                        <span class="absolute flex items-center justify-center w-8 h-8 bg-blue-100 rounded-full -left-4 ring-8 ring-white shadow-sm text-sm">
                            🔵
                        </span>
                        <h3 class="mb-1 text-lg font-bold text-gray-900">Distribusi Pertama (Aset Keluar)</h3>
                        <time class="block mb-2 text-sm font-normal text-gray-400">
                            {{ \Carbon\Carbon::parse($firstOutgoing->created_at)->translatedFormat('d F Y (H:i)') }}
                            <span class="text-gray-300 ml-2">|</span> 
                            <span class="text-[#018F8F] ml-2 font-semibold text-xs">Oleh: {{ $firstOutgoing->user->name ?? 'Sistem' }}</span>
                        </time>
                        
                        @php
                            // Logika Detektif
                            $lokasiAwalId = $firstOutgoing->location_id;
                            $kondisiAwal = $firstOutgoing->condition;
                            $catatanAwal = $firstOutgoing->notes; // Ambil catatan bawaannya

                            if ($histories->isNotEmpty()) {
                                // Cari histori paling tua yang pertama kali mengubah lokasi
                                $historiLokasiPertama = $histories->first(function ($h) {
                                    return isset($h->old_values['location_id']);
                                });
                                if ($historiLokasiPertama) {
                                    $lokasiAwalId = $historiLokasiPertama->old_values['location_id'];
                                }

                                // Cari histori paling tua yang pertama kali mengubah kondisi
                                $historiKondisiPertama = $histories->first(function ($h) {
                                    return isset($h->old_values['condition']);
                                });
                                if ($historiKondisiPertama) {
                                    $kondisiAwal = $historiKondisiPertama->old_values['condition'];
                                }

                                // Cari histori paling tua yang pertama kali mengubah notes
                                $historiNotesPertama = $histories->first(function ($h) {
                                    return isset($h->old_values['notes']);
                                });
                                if ($historiNotesPertama) {
                                    $catatanAwal = $historiNotesPertama->old_values['notes'];
                                }
                            }
                        @endphp

                        <div class="text-gray-600 bg-gray-50 p-4 border border-gray-200 rounded-xl">
                            <p class="mb-2">
                                Perangkat pertama kali dikeluarkan/dipasang di lokasi <b>{{ $locations[$lokasiAwalId] ?? $lokasiAwalId }}</b> dengan kondisi awal <b>{{ $kondisiAwal }}</b>.
                            </p>
                            <p class="text-sm">
                                <b>Catatan:</b> {{ $catatanAwal ?: 'Tidak ada catatan.' }}
                            </p>
                        </div>
                    </div>
                            
                            {{-- KOTAK KUNING: TIMELINE PERJALANAN ASET --}}
                            @foreach($timeline as $event)
                                @if($event['is_history'])
                                    {{-- RENDER JIKA INI ADALAH HISTORI UPDATE/HAPUS --}}
                                    @php $history = $event['data']; @endphp
                                    <div class="mb-10 ml-8">
                                        <span class="absolute flex items-center justify-center w-8 h-8 bg-yellow-100 rounded-full -left-4 ring-8 ring-white shadow-sm text-sm">
                                            🟡
                                        </span>
                                        <h3 class="mb-1 text-lg font-bold text-gray-900">Update Status/Pemindahan</h3>
                                        <time class="block mb-2 text-sm font-normal text-gray-400">
                                            {{ \Carbon\Carbon::parse($history->created_at)->translatedFormat('d F Y (H:i)') }} 
                                            <span class="text-gray-300 ml-2">|</span> 
                                            <span class="text-[#018F8F] ml-2 font-semibold text-xs">Oleh: {{ $history->user->name ?? 'Sistem' }}</span>
                                        </time>
                                        
                                        <div class="text-gray-600 bg-yellow-50 p-4 rounded-xl border border-gray-200">
                                            <ul class="list-disc ml-5 space-y-2">
                                                @foreach($history->new_values as $key => $newValue)
                                                    @php
                                                        $oldValue = $history->old_values[$key] ?? '-';
                                                        $newValueStr = $newValue;
                                                        
                                                        // Logika translasi dari ID ke Nama Lokasi
                                                        if ($key == 'location_id') {
                                                            $label = 'Lokasi';
                                                            $oldValue = $locations[$oldValue] ?? $oldValue;
                                                            $newValueStr = $locations[$newValueStr] ?? $newValueStr;
                                                        } elseif ($key == 'condition') {
                                                            $label = 'Kondisi';
                                                        } else {
                                                            $label = ucfirst($key);
                                                        }
                                                    @endphp
                                                    <li>
                                                        <b>{{ $label }}</b> diubah dari 
                                                        <span class="text-red-500 mr-1">{{ $oldValue }}</span> 
                                                        &rarr; 
                                                        <span class="text-green-600 font-bold ml-1">{{ $newValueStr }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                @else
                                    {{-- RENDER JIKA INI ADALAH ASET DIKELUARKAN LAGI (REDISTRIBUSI) --}}
                                    @php 
                                        $outData = $event['data']; 
                                        
                                        // LOGIKA DETEKTIF v3.0 (Khusus Redistribusi)
                                        $lokasiAwalRedis = $outData->location_id;
                                        $kondisiAwalRedis = $outData->condition;
                                        $catatanAwalRedis = $outData->notes;
                                        
                                        // Filter: Cari histori yang cuma berelasi dengan ID mutasi ini aja
                                        $historiKhususSiklusIni = $histories->where('asset_out_goings_id', $outData->id);
                                        
                                        if ($historiKhususSiklusIni->isNotEmpty()) {
                                            $hLokasi = $historiKhususSiklusIni->first(function($h) { return isset($h->old_values['location_id']); });
                                            if ($hLokasi) $lokasiAwalRedis = $hLokasi->old_values['location_id'];
                                            
                                            $hKondisi = $historiKhususSiklusIni->first(function($h) { return isset($h->old_values['condition']); });
                                            if ($hKondisi) $kondisiAwalRedis = $hKondisi->old_values['condition'];
                                            
                                            $hNotes = $historiKhususSiklusIni->first(function($h) { return isset($h->old_values['notes']); });
                                            if ($hNotes) $catatanAwalRedis = $hNotes->old_values['notes'];
                                        }
                                    @endphp

                                    <div class="mb-10 ml-8">
                                        <span class="absolute flex items-center justify-center w-8 h-8 bg-yellow-100 rounded-full -left-4 ring-8 ring-white shadow-sm text-sm">
                                            📦
                                        </span>
                                        <h3 class="mb-1 text-lg font-bold text-gray-900">Didistribusikan Kembali (Aset Keluar)</h3>
                                        <time class="block mb-2 text-sm font-normal text-gray-400">
                                            {{ \Carbon\Carbon::parse($outData->created_at)->translatedFormat('d F Y (H:i)') }} 
                                            <span class="text-gray-300 ml-2">|</span> 
                                            <span class="text-[#018F8F] ml-2 font-semibold text-xs">Oleh: {{ $outData->user->name ?? 'Sistem' }}</span>
                                        </time>
                                        
                                        <div class="text-gray-600 bg-yellow-50 p-4 rounded-xl border border-gray-200">
                                            <p class="mb-2">Aset kembali dikeluarkan dari gudang dengan rincian:</p>
                                            <ul class="list-disc ml-5 space-y-1">
                                                <li><b>Lokasi Tujuan:</b> <span class="text-green-600 font-bold">{{ $locations[$lokasiAwalRedis] ?? $lokasiAwalRedis }}</span></li>
                                                <li><b>Kondisi:</b> <span class="text-green-600 font-bold">{{ $kondisiAwalRedis }}</span></li>
                                                <li><b>Catatan:</b> {{ $catatanAwalRedis ?: 'Tidak ada catatan.' }}</li>
                                            </ul>
                                        </div>
                                    </div>
                                @endif
                            @endforeach

                            {{-- KOTAK HIJAU: KONDISI SAAT INI --}}
                            <div class="ml-8">
                                <span class="absolute flex items-center justify-center w-8 h-8 bg-green-100 rounded-full -left-4 ring-8 ring-white shadow-sm text-sm">
                                    🟢
                                </span>
                                <h3 class="text-lg font-bold text-gray-900">Kondisi Saat Ini</h3>
                                <p class="text-sm text-gray-800 mt-2 bg-green-50 p-3 rounded-xl border border-gray-200 inline-block shadow-sm">
                                    Saat ini perangkat berada di lokasi <b>{{ $locations[$outgoing->location_id] ?? $outgoing->location_id }}</b> dengan kondisi <b>{{ $outgoing->condition }}</b>.
                                </p>
                            </div>

                        </div>
                    </div>
                @endif
            @endif

        </div>
    </div>
</x-app-layout>