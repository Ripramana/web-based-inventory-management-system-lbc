<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Sistem Manajemen Inventaris IT') }}
        </h2>
    </x-slot>

    <!-- 👇 MODIFIKASI: Wrapper Alpine.js untuk mendeteksi muncul/tidaknya Pop-up -->
    <div class="py-6 space-y-6" x-data="{ showMaintenanceModal: {{ (isset($upcomingMaintenances) && $upcomingMaintenances->isNotEmpty()) ? 'true' : 'false' }} }">
        
        <!-- 👇 MODIFIKASI: Kodingan Pop-up Modal Maintenance -->
        @if(isset($upcomingMaintenances) && $upcomingMaintenances->isNotEmpty())
        <div x-show="showMaintenanceModal" class="fixed inset-0 z-[9999] overflow-y-auto" style="display: none;">
            <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" @click="showMaintenanceModal = false"></div>
            <div class="flex min-h-full items-center justify-center p-4 text-center">
                <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-xl" x-show="showMaintenanceModal" x-transition>
                    
                    <div class="bg-red-50 px-6 py-4 border-b border-red-100 flex items-center gap-3">
                        <div class="bg-red-100 p-2 rounded-full text-red-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-red-700">Peringatan Jadwal Maintenance!</h3>
                    </div>

                    <div class="px-6 py-4">
                        <p class="text-sm text-gray-600 mb-4">Terdapat perangkat di lapangan yang memerlukan perawatan dalam waktu dekat:</p>
                        
                        <div class="max-h-64 overflow-y-auto space-y-3 pr-2">
                            @foreach($upcomingMaintenances as $item)
                                <div class="bg-gray-50 border border-gray-100 p-3 rounded-xl flex justify-between items-center hover:bg-red-50 transition-colors">
                                    <div>
                                        <p class="font-bold text-gray-800">{{ $item->asset->name }} <span class="text-xs font-mono bg-white border border-gray-200 px-1 py-0.5 rounded ml-1 text-gray-600">{{ $item->serial_number }}</span></p>
                                        <p class="text-xs text-gray-500 mt-1">📍 Lokasi: {{ $item->location->name ?? '-' }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs text-gray-400 uppercase font-bold tracking-wider">Jadwal</p>
                                        <p class="text-sm font-bold text-red-600">{{ \Carbon\Carbon::parse($item->next_maintenance_date)->format('d M Y') }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-gray-50 px-6 py-4 flex justify-end rounded-b-2xl">
                        <button @click="showMaintenanceModal = false" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-xl shadow-md transition-colors">Tutup & Lanjutkan</button>
                    </div>
                </div>
            </div>
        </div>
        @endif
        <!-- ☝️ AKHIR MODIFIKASI POP-UP -->


        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
                <div class="bg-white p-6 rounded-2xl shadow-md hover:shadow-lg transition-shadow duration-300 border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Aset Aktif (Baik)</p>
                        <h3 class="text-3xl font-extrabold text-gray-800 mt-1">{{ $totalBaik }}</h3>
                    </div>
                    <div class="p-3 bg-green-50 rounded-xl text-green-600 text-2xl">💻</div>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-md hover:shadow-lg transition-shadow duration-300 border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Dalam Perawatan</p>
                        <h3 class="text-3xl font-extrabold text-gray-800 mt-1">{{ $totalMaintenance }}</h3>
                    </div>
                    <div class="p-3 bg-yellow-50 rounded-xl text-yellow-600 text-2xl">🔧</div>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-md hover:shadow-lg transition-shadow duration-300 border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Aset Rusak</p>
                        <h3 class="text-3xl font-extrabold text-gray-800 mt-1">{{ $totalRusak }}</h3>
                    </div>
                    <div class="p-3 bg-red-50 rounded-xl text-red-600 text-2xl">❌</div>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-md hover:shadow-lg transition-shadow duration-300 border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Pengguna Sistem</p>
                        <h3 class="text-3xl font-extrabold text-gray-800 mt-1">{{ $totalUser }}</h3>
                    </div>
                    <div class="p-3 bg-blue-50 rounded-xl text-blue-600 text-2xl">👥</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl shadow-md hover:shadow-lg transition-shadow duration-300 border border-gray-100 lg:col-span-1">
                    <h4 class="text-lg font-bold text-gray-800 mb-4">Persentase Kondisi Aset</h4>
                    <div id="chart-kondisi" class="flex justify-center"></div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-md hover:shadow-lg transition-shadow duration-300 border border-gray-100 lg:col-span-2">
                    <h4 class="text-lg font-bold text-gray-800 mb-4">Lokasi dengan Aset Terbanyak</h4>
                    <div id="chart-lokasi"></div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <div class="bg-white p-6 rounded-2xl shadow-md hover:shadow-lg transition-shadow duration-300 border border-gray-100 lg:col-span-1 flex flex-col">
                    <div class="mb-4">
                        <h4 class="text-lg font-bold text-gray-800">⚠️ Peringatan Batas Stok</h4>
                        <p class="text-xs text-gray-400 mt-0.5">Daftar item master dengan stok kritis di bawah batas minimum.</p>
                    </div>
                    
                    <div class="space-y-3 overflow-y-auto max-h-[350px] flex-1 pr-2">
                        @forelse($lowStockAssets as $asset)
                            <div class="p-3 bg-red-50/60 rounded-xl border border-red-100 flex justify-between items-center">
                                <div>
                                    <h5 class="text-sm font-bold text-gray-800">{{ $asset->name }}</h5>
                                    <p class="text-xs text-red-600 font-medium mt-0.5">Sisa Stok: <b>{{ $asset->stock }}</b> (Batas: {{ $asset->min_stock }})</p>
                                </div>
                                <span class="bg-red-100 text-red-700 text-xs px-2.5 py-1 rounded-lg font-extrabold">Kritis</span>
                            </div>
                        @empty
                            <div class="text-center py-12 text-gray-400">
                                <p class="text-2xl">✅</p>
                                <p class="text-xs mt-2 font-medium">Semua stok barang di gudang aman.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-md hover:shadow-lg transition-shadow duration-300 border border-gray-100 lg:col-span-2">
                    <div class="mb-4">
                        <h4 class=" font-bold text-gray-800 text-lg">📋 Log Mutasi Keluar Terbaru</h4>
                        <p class="text-xs text-gray-400 mt-0.5">Rekam jejak 5 transaksi distribusi barang terakhir.</p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-600">
                            <thead class="bg-gray-50 text-gray-500 uppercase font-bold text-[10px] tracking-wider border-b border-gray-100">
                                <tr>
                                    <th class="px-4 py-3 rounded-tl-xl">Tanggal</th>
                                    <th class="px-4 py-3">Nama Aset</th>
                                    <th class="px-4 py-3">Lokasi Tujuan</th>
                                    <th class="px-4 py-3 text-center rounded-tr-xl">Kondisi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($recentActivities as $act)
                                    <tr class="hover:bg-gray-50/50 transition-colors">
                                        <td class="px-4 py-3 text-xs text-gray-500">{{ \Carbon\Carbon::parse($act->date)->format('d M Y') }}</td>
                                        <td class="px-4 py-3 font-bold text-gray-800">{{ $act->asset->name }}</td>
                                        <td class="px-4 py-3 text-gray-600 font-medium">{{ $act->location->name ?? '-' }}</td>
                                        <td class="px-4 py-3 text-center">
                                            @if($act->condition == 'Baik')
                                                <span class="bg-green-100 text-green-700 px-2.5 py-0.5 rounded-full text-[11px] font-bold">Baik</span>
                                            @elseif($act->condition == 'Rusak')
                                                <span class="bg-red-100 text-red-700 px-2.5 py-0.5 rounded-full text-[11px] font-bold">Rusak</span>
                                            @else
                                                <span class="bg-yellow-100 text-yellow-700 px-2.5 py-0.5 rounded-full text-[11px] font-bold">Pemeliharaan</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-12 text-gray-400 text-xs">Belum ada data distribusi mutasi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            
            // 1. RENDER DOUGHNUT CHART (KONDISI ASET)
            var optionsDoughnut = {
                series: @json($chartKondisi), 
                chart: { 
                    type: 'donut', 
                    height: 280, 
                    fontFamily: 'inherit',
                    // Tambahan shadow tipis biar grafiknya agak "melayang"
                    dropShadow: {
                        enabled: true,
                        color: '#000',
                        top: 3,
                        left: 0,
                        blur: 4,
                        opacity: 0.05
                    }
                },
                labels: ['Baik', 'Pemeliharaan', 'Rusak'],
                // Warnanya dibikin pastel & nyambung sama tema tosca lo
                colors: ['#018F8F', '#F5A623', '#F43F5E'], 
                stroke: {
                    width: 3,
                    colors: ['#ffffff'] // Garis pemisah antar potongan donat
                },
                plotOptions: {
                    pie: { 
                        donut: { 
                            size: '75%' // Cincin dibikin lebih tipis biar elegan
                        } 
                    }
                },
                dataLabels: { enabled: false },
                legend: { 
                    position: 'bottom', 
                    markers: { radius: 12 } 
                }
            };
            var chartDoughnut = new ApexCharts(document.querySelector("#chart-kondisi"), optionsDoughnut);
            chartDoughnut.render();

            // 2. RENDER BAR CHART (TOP 5 LOKASI)
            var optionsBar = {
                series: [{ name: 'Total Barang', data: @json($locationTotals) }],
                chart: { type: 'bar', height: 280, fontFamily: 'inherit', toolbar: { show: false } },
                plotOptions: {
                    bar: { borderRadius: 6, horizontal: true, distributed: true, dataLabels: { position: 'bottom' } }
                },
                // INI YANG DIUBAH: Gradasi warna toska dari tua ke muda
                colors: ['#014D4D', '#016E6E', '#018F8F', '#34A5A5', '#67BBBB'], 
                dataLabels: { enabled: true, textAnchor: 'start', style: { colors: ['#fff'] }, offsetX: 0, dropShadow: { enabled: true } },
                xaxis: { categories: @json($locationNames) },
                yaxis: { labels: { show: true, style: { fontWeight: 600 } } },
                legend: { show: false }
            };
            var chartBar = new ApexCharts(document.querySelector("#chart-lokasi"), optionsBar);
            chartBar.render();
        });
    </script>
</x-app-layout>