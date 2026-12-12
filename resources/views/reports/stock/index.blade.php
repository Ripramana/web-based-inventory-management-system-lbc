<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Stok Aset') }}
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-6">
            
            <div class="bg-white p-4 rounded-2xl shadow-md mb-6 flex flex-col md:flex-row justify-between items-center gap-4 border border-gray-100">
                
                <form action="{{ route('reports.stock.index') }}" method="GET" class="w-full md:w-auto flex flex-col md:flex-row gap-3 items-center flex-1">
                    <div class="relative w-full md:w-64 shrink-0">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari aset atau ID..." class="pl-9 w-full rounded-xl border-gray-200 text-sm focus:border-[#018F8F] py-2">
                    </div>

                    <div class="flex items-center gap-2 w-full md:w-auto">
                        <span class="text-sm font-bold text-gray-600 hidden lg:block">Filter:</span>
                        <select name="filter" class="rounded-xl border-gray-200 text-sm focus:border-[#018F8F] w-full md:w-48 py-2">
                            <option value="semua" {{ request('filter') == 'semua' ? 'selected' : '' }}>Semua Aset</option>
                            <option value="minimum" {{ request('filter') == 'minimum' ? 'selected' : '' }}>Stok Minimum</option>
                            <option value="habis" {{ request('filter') == 'habis' ? 'selected' : '' }}>Stok Habis (0)</option>
                        </select>
                    </div>

                    <button type="submit" class="bg-gray-800 hover:bg-gray-700 text-white px-5 py-2 rounded-xl text-sm font-semibold transition-colors w-full md:w-auto">
                        Cari
                    </button>

                    @if(request()->has('search') || (request()->has('filter') && request('filter') != 'semua'))
                        <a href="{{ route('reports.stock.index') }}" class="px-3 py-2 text-sm text-gray-500 hover:text-red-500 font-medium">Reset</a>
                    @endif
                </form>

                <a href="{{ route('reports.stock.pdf', ['filter' => request('filter'), 'search' => request('search')]) }}" target="_blank" class="bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-6 rounded-xl shadow-md transition-all flex items-center gap-2 w-full md:w-auto justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Export ke PDF
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-md rounded-2xl border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead class="bg-gray-100 text-gray-800 uppercase tracking-wider font-bold text-xs border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 w-40 whitespace-nowrap">No.</th>
                                <th class="px-6 py-4">Nama Aset</th>
                                <th class="px-6 py-4">Kategori</th>
                                <th class="px-6 py-4 text-center">Jumlah Stok</th>
                                <th class="px-6 py-4 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($assets as $asset)
                            <tr class="hover:bg-gray-100/100 transition-colors">
                                <td class="px-6 py-4 font-mono font-bold text-gray-600">{{ $loop->iteration }}.</td>
                                <td class="px-6 py-4 font-medium text-gray-800">{{ $asset->name }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $asset->category->name ?? '-' }}</td>
                                <td class="px-6 py-4 text-center font-bold text-lg">
                                    {{ $asset->stock }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($asset->stock <= 0)
                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">Habis</span>
                                    @elseif($asset->stock <= $asset->min_stock)
                                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">Minimum</span>
                                    @else
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Aman</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">Tidak ada data aset yang sesuai dengan filter.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>