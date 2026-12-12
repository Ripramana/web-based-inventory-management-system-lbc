<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Aset Masuk') }}
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-6">
            
            <div class="bg-white p-4 rounded-2xl shadow-md mb-6 border border-gray-100 flex flex-col xl:flex-row justify-between items-start xl:items-center gap-4">
                
                <form action="{{ route('reports.incoming.index') }}" method="GET" class="flex flex-wrap items-center gap-3 w-full xl:w-auto">
                    
                    <div class="relative w-full sm:w-64">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari aset atau supplier..." 
                            class="w-full rounded-xl border-gray-200 focus:border-[#018F8F] focus:ring focus:ring-[#018F8F]/20 text-sm py-2">
                    </div>

                    <div class="flex items-center gap-2">
                        <label class="text-sm text-gray-600 font-medium hidden sm:block">Filter:</label>
                        <select name="period" id="periodSelect" onchange="toggleDateRange()" class="rounded-xl border-gray-200 focus:border-[#018F8F] focus:ring focus:ring-[#018F8F]/20 text-sm py-2">
                            <option value="semua" {{ $filterPeriod == 'semua' ? 'selected' : '' }}>Semua Waktu</option>
                            <option value="bulan_ini" {{ $filterPeriod == 'bulan_ini' ? 'selected' : '' }}>Bulan Ini</option>
                            <option value="bulan_lalu" {{ $filterPeriod == 'bulan_lalu' ? 'selected' : '' }}>Bulan Lalu</option>
                            <option value="tahun_ini" {{ $filterPeriod == 'tahun_ini' ? 'selected' : '' }}>Tahun Ini</option>
                            <option value="rentang_tanggal" {{ $filterPeriod == 'rentang_tanggal' ? 'selected' : '' }}>Rentang Tanggal</option>
                        </select>
                    </div>

                    <div id="dateRangeWrapper" class="{{ $filterPeriod == 'rentang_tanggal' ? 'flex' : 'hidden' }} flex-wrap items-center gap-2 w-full sm:w-auto bg-gray-50 p-2 rounded-xl border border-gray-200">
                        <input type="date" name="start_date" value="{{ request('start_date') }}" class="rounded-lg border-gray-300 focus:border-[#018F8F] focus:ring focus:ring-[#018F8F]/20 text-sm py-1">
                        <span class="text-gray-500 text-sm font-medium">s/d</span>
                        <input type="date" name="end_date" value="{{ request('end_date') }}" class="rounded-lg border-gray-300 focus:border-[#018F8F] focus:ring focus:ring-[#018F8F]/20 text-sm py-1">
                    </div>

                    <button type="submit" class="bg-gray-800 hover:bg-gray-700 text-white px-5 py-2 rounded-xl text-sm font-semibold transition-colors w-full sm:w-auto">
                        Cari Data
                    </button>
                </form>

                <a href="{{ route('reports.incoming.pdf', ['period' => request('period'), 'search' => request('search'), 'start_date' => request('start_date'), 'end_date' => request('end_date')]) }}" target="_blank" class="bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-6 rounded-xl shadow-md transition-all flex items-center gap-2 w-full xl:w-auto justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Export PDF
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-md rounded-2xl border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead class="bg-gray-100 text-gray-800 uppercase tracking-wider font-bold text-xs border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 w-24">No.</th>
                                <th class="px-6 py-4 w-32">Tanggal</th>
                                <th class="px-6 py-4">Aset (ID & Nama)</th>
                                <th class="px-6 py-4">Supplier</th>
                                <th class="px-6 py-4 text-center">Jumlah</th>
                                <th class="px-6 py-4">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($incomings as $incoming) 
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-mono font-bold text-gray-600">
                                        {{ $incomings->total() - $incomings->firstItem() - $loop->index + 1 }}.
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 font-medium">
                                        {{ \Carbon\Carbon::parse($incoming->date)->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-[#018F8F]">{{ $incoming->asset->id }}</div>
                                        <div class="text-gray-800 font-medium">{{ $incoming->asset->name }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $incoming->supplier->name ?? '-' }} 
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-green-100 text-green-700 font-bold">
                                            +{{ $incoming->quantity }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-500 text-xs">
                                        <div class="line-clamp-2">{{ $incoming->notes ?? '-' }}</div>
                                    </td>
                                </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        <p>Tidak ada data aset yang sesuai dengan filter.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($incomings->hasPages())
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                    {{ $incomings->appends(request()->query())->links() }}
                </div>
                @endif
                
            </div>

        </div>
    </div>

    <script>
        function toggleDateRange() {
            const period = document.getElementById('periodSelect').value;
            const wrapper = document.getElementById('dateRangeWrapper');
            
            if (period === 'rentang_tanggal') {
                wrapper.classList.remove('hidden');
                wrapper.classList.add('flex');
            } else {
                wrapper.classList.add('hidden');
                wrapper.classList.remove('flex');
                // Kosongin inputan kalau user milih opsi lain
                document.querySelector('input[name="start_date"]').value = '';
                document.querySelector('input[name="end_date"]').value = '';
            }
        }
    </script>
</x-app-layout>