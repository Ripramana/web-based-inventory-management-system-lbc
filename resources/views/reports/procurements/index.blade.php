<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Logbook Pengadaan IT') }}
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-6">
            
            <div class="bg-white p-4 rounded-2xl shadow-md mb-6 flex flex-col md:flex-row justify-between items-center gap-4 border border-gray-100">
                
                <form action="{{ route('reports.procurement.index') }}" method="GET" class="w-full md:w-auto flex flex-col md:flex-row gap-3 items-center flex-1">

                    <div class="flex items-center gap-2 w-full md:w-auto">
                        <span class="text-sm font-bold text-gray-600 hidden lg:block">Filter:</span>
                        <select name="status" class="rounded-xl border-gray-200 text-sm focus:border-[#018F8F] w-full md:w-48 py-2">
                            <option value="">Semua Status</option>
                            <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>⏳ Menunggu</option>
                            <option value="Diproses" {{ request('status') == 'Diproses' ? 'selected' : '' }}>🔄 Diproses</option>
                            <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>✅ Selesai</option>
                            <option value="Dibatalkan" {{ request('status') == 'Dibatalkan' ? 'selected' : '' }}>❌ Dibatalkan</option>
                        </select>
                    </div>

                    <button type="submit" class="bg-gray-800 hover:bg-gray-700 text-white px-5 py-2 rounded-xl text-sm font-semibold transition-colors w-full md:w-auto">
                        Filter
                    </button>

                    @if(request()->has('status') && request('status') != '')
                        <a href="{{ route('reports.procurement.index') }}" class="px-3 py-2 text-sm text-gray-600 hover:text-black bg-gray-100 hover:bg-gray-200 rounded-xl font-medium">Reset</a>
                    @endif
                </form>

                <a href="{{ route('reports.procurement.pdf', ['status' => request('status')]) }}" target="_blank" class="bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-6 rounded-xl shadow-md transition-all flex items-center gap-2 w-full md:w-auto justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Export ke PDF
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-md rounded-2xl border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead class="bg-gray-100 text-gray-800 uppercase tracking-wider font-bold text-xs border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 w-24">No.</th>
                                <th class="px-6 py-4">Tanggal</th>
                                <th class="px-6 py-4 w-32 md:w-48">Nama Barang</th>
                                <th class="px-6 py-4">Supplier</th>
                                <th class="px-6 py-4 text-center">Jumlah</th>
                                <th class="px-6 py-4">Spesifikasi / Kebutuhan</th>
                                <th class="px-6 py-4 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($procurements as $proc)
                            <tr class="hover:bg-gray-100/100 transition-colors align-middle">
                                <td class="px-6 py-4 font-mono font-bold text-gray-600">{{ $procurements->total() - $procurements->firstItem() - $loop->index + 1 }}.</td>
                                <td class="px-6 py-4 text-gray-800">{{ $proc->created_at->format('d M Y') }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-[#018F8F] w-32 md:w-40 lg:w-48 whitespace-normal break-all overflow-hidden">
                                        {{ $proc->item_name }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-800 font-medium">
                                    {{ $proc->supplier->name ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-center font-bold text-lg">{{ $proc->quantity }}</td>
                                <td class="px-6 py-4 text-xs text-gray-500">
                                    <div class="w-40 md:w-56 lg:w-64 max-h-28 overflow-y-auto whitespace-pre-line break-words pr-2 [&::-webkit-scrollbar]:w-1.5 [&::-webkit-scrollbar-track]:bg-transparent [&::-webkit-scrollbar-thumb]:bg-gray-300 [&::-webkit-scrollbar-thumb]:rounded-full hover:[&::-webkit-scrollbar-thumb]:bg-[#018F8F]/50">
                                        {{ $proc->specifications ?? '-' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($proc->status == 'Menunggu')
                                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">Menunggu</span>
                                    @elseif($proc->status == 'Diproses')
                                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">Diproses</span>
                                    @elseif($proc->status == 'Selesai')
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Selesai</span>
                                    @else
                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">Dibatalkan</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500">Tidak ada data logbook pengadaan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-100">
                    {{ $procurements->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>