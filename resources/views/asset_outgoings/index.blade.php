<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mutasi Aset Keluar') }}
        </h2>
    </x-slot>

    <div class="py-4" x-data="{
        showAddModal: false,
        showViewModal: false,
        showEditModal: false,
        
        // Data penampung untuk View & Edit
        selectedData: {},
        editActionUrl: '',

        openView(data) {
            this.selectedData = data;
            this.showViewModal = true;
        },

        openEdit(data, url) {
            this.selectedData = data;
            this.editActionUrl = url;
            this.showEditModal = true;
        }
    }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-6">
            
            @if(session('error'))
            <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm" role="alert">
                <p class="font-bold">Gagal!</p>
                <p>{{ session('error') }}</p>
            </div>
            @endif

            <div class="bg-white p-4 rounded-2xl shadow-md mb-6 flex flex-col md:flex-row justify-between items-center gap-4 border border-gray-100">
                <form action="{{ route('asset_outgoings.index') }}" method="GET" class="w-full md:w-3/4 flex flex-col md:flex-row gap-3">
                    
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari aset atau S/N..." class="pl-10 py-2 w-full rounded-xl border-gray-200 focus:border-[#018F8F] text-sm">
                    </div>

                    <select name="condition" class="rounded-xl border-gray-200 text-sm focus:border-[#018F8F] py-2">
                        <option value="">Semua Kondisi</option>
                        <option value="Baik" {{ request('condition') == 'Baik' ? 'selected' : '' }}>Baik</option>
                        <option value="Rusak" {{ request('condition') == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                        <option value="Pemeliharaan" {{ request('condition') == 'Pemeliharaan' ? 'selected' : '' }}>Pemeliharaan</option>
                    </select>

                    <select name="location_id" class="rounded-xl border-gray-200 text-sm focus:border-[#018F8F] py-2">
                        <option value="">Semua Lokasi</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                        @endforeach
                    </select>

                    <button type="submit" class="bg-gray-800 hover:bg-gray-700 text-white px-5 py-2 rounded-xl text-sm font-semibold transition-colors">Filter</button>
                    @if(request()->has('search') || request()->has('condition') || request()->has('location_id'))
                        <a href="{{ route('asset_outgoings.index') }}" class="px-4 py-2 text-sm text-gray-600 hover:text-black bg-gray-100 hover:bg-gray-200 rounded-xl font-medium">Reset</a>
                    @endif
                </form>

                <button @click="showAddModal = true" class="bg-[#018F8F] hover:bg-[#017a7a] text-white font-semibold py-2 px-6 rounded-xl shadow-md transition-all flex items-center gap-2 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Aset Keluar
                </button>
            </div>

            <div class="bg-white overflow-hidden shadow-md rounded-2xl border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead class="bg-gray-100 text-gray-800 uppercase tracking-wider font-bold text-xs border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 w-24">No.</th>
                                <th class="px-6 py-4 w-32">Tanggal</th>
                                <th class="px-6 py-4">Aset (ID & Nama)</th>
                                <th class="px-6 py-4">Lokasi</th>
                                <th class="px-6 py-4 text-center">Jumlah</th>
                                <th class="px-6 py-4">Serial Number</th>
                                <th class="px-6 py-4 text-center">Kondisi</th>
                                <th class="px-6 py-4 text-center w-32">Opsi</th> 
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($outgoings as $outgoing)
                            <tr class="hover:bg-gray-100/100 transition-colors">
                                <td class="px-6 py-4 font-mono font-bold text-gray-600">
                                    {{ $outgoings->total() - $outgoings->firstItem() - $loop->index + 1 }}.
                                </td>
                                <td class="px-6 py-4 text-gray-600">{{ \Carbon\Carbon::parse($outgoing->date)->format('d M Y') }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-[#018F8F]">{{ $outgoing->asset->id }}</div>
                                    <div class="text-gray-800 font-medium">{{ $outgoing->asset->name }}</div>
                                </td>
                                <td class="px-6 py-4 text-gray-600 font-medium">{{ $outgoing->location->name ?? '-' }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-red-100 text-red-700 font-bold">
                                        -{{ $outgoing->quantity }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-600 font-mono text-xs">
                                    {{ $outgoing->serial_number ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($outgoing->condition == 'Baik')
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Baik</span>
                                    @elseif($outgoing->condition == 'Rusak')
                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">Rusak</span>
                                    @else
                                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">Pemeliharaan</span>
                                    @endif
                                </td>
                                
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        
                                        <!-- 👇 MODIFIKASI: Menambahkan parameter nextMaintenance ke fungsi openView -->
                                        <button @click="openView({
                                            id: '{{ $outgoing->id }}', date: '{{ $outgoing->date }}', assetName: '{{ addslashes($outgoing->asset->name) }}',
                                            locName: '{{ addslashes($outgoing->location->name ?? '-') }}', qty: '{{ $outgoing->quantity }}',
                                            sn: '{{ addslashes($outgoing->serial_number ?? '-') }}', condition: '{{ $outgoing->condition }}', notes: '{{ addslashes($outgoing->notes ?? '-') }}',
                                            nextMaintenance: '{{ $outgoing->next_maintenance_date ? \Carbon\Carbon::parse($outgoing->next_maintenance_date)->format('d F Y') : '-' }}'
                                        })" class="p-2 text-gray-400 hover:text-[#018F8F] hover:bg-blue-100 bg-gray-50 rounded-lg transition" title="Lihat Detail">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                        </button>

                                        <!-- 👇 MODIFIKASI: Menambahkan parameter nextMaintenance ke fungsi openEdit -->
                                        <button @click="openEdit({
                                            date: '{{ $outgoing->date }}', locId: '{{ $outgoing->location_id }}', sn: '{{ addslashes($outgoing->serial_number) }}',
                                            condition: '{{ $outgoing->condition }}', notes: '{{ addslashes($outgoing->notes) }}', assetName: '{{ addslashes($outgoing->asset->name) }}',
                                            nextMaintenance: '{{ $outgoing->next_maintenance_date ?? '' }}'
                                        }, '{{ route('asset_outgoings.update', $outgoing->id) }}')" class="p-2 text-gray-400 hover:text-yellow-600 hover:bg-yellow-50 bg-gray-50 rounded-lg transition" title="Edit Status">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>                                        </button>

                                        <form action="{{ route('asset_outgoings.destroy', $outgoing->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="confirmDelete(event, this.closest('form'))" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 bg-gray-50 rounded-lg transition" title="Batalkan Transaksi">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>

                                    </div>
                                </td> 
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="px-6 py-8 text-center text-gray-500">Belum ada aktivitas barang keluar.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-100">
                    {{ $outgoings->links() }}
                </div>
            </div>

            <!-- MODAL TAMBAH ASET -->
            <div x-show="showAddModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                <div class="fixed inset-0 bg-black/50 transition-opacity" @click="showAddModal = false"></div>
                <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                    <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-2xl" x-show="showAddModal" x-transition>
                        
                        <div class="bg-gray-50 px-4 pb-4 pt-5 sm:p-6 sm:pb-4 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="text-xl font-bold leading-6 text-gray-900">Input Aset Keluar</h3>
                            <button @click="showAddModal = false" class="text-gray-400 hover:text-gray-500"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg></button>
                        </div>

                        <form action="{{ route('asset_outgoings.store') }}" method="POST">
                            @csrf
                            <div class="px-6 py-6 space-y-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Keluar <span class="text-red-500">*</span></label><input type="date" name="date" required value="{{ date('Y-m-d') }}" class="w-full rounded-xl border-gray-200 focus:border-[#018F8F] text-sm"></div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi Tujuan <span class="text-red-500">*</span></label>
                                        <select name="location_id" required class="w-full rounded-xl border-gray-200 focus:border-[#018F8F] text-sm">
                                            <option value="">-- Pilih Lokasi --</option>
                                            @foreach($locations as $location)
                                                <option value="{{ $location->id }}">{{ $location->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                    <div class="md:col-span-3">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Aset <span class="text-red-500">*</span></label>
                                        <select name="asset_id" required class="w-full rounded-xl border-gray-200 focus:border-[#018F8F] text-sm">
                                            <option value="">-- Cari & Pilih Aset --</option>
                                            @foreach($assets as $asset)
                                                <option value="{{ $asset->id }}">[{{ $asset->id }}] - {{ $asset->name }} (Stok: {{ $asset->stock }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Jumlah <span class="text-red-500">*</span></label><input type="number" name="quantity" min="1" required placeholder="Jumlah harus 1" class="w-full rounded-xl border-gray-200 focus:border-[#018F8F] text-sm"></div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi <span class="text-red-500">*</span></label>
                                        <select name="condition" required class="w-full rounded-xl border-gray-200 focus:border-[#018F8F] text-sm">
                                            <option value="Baik">Baik</option><option value="Rusak">Rusak</option><option value="Pemeliharaan">Pemeliharaan</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Serial Number <span class="text-red-500">*</span></label>
                                        <input type="text" name="serial_number" required placeholder="S/N Aset..." class="w-full rounded-xl border-gray-200 focus:border-[#018F8F] text-sm">
                                    </div>                                
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Jadwal Maintenance (Opsional)</label>
                                    <input type="date" name="next_maintenance_date" class="w-full rounded-xl border-gray-200 focus:border-[#018F8F] text-sm">
                                    <p class="text-xs text-gray-500 mt-1">Isi jika aset fisik di lapangan butuh perawatan berkala, namun kosongkan jika tidak.</p>
                                </div>

                                <div><label class="block text-sm font-medium text-gray-700 mb-1">Keterangan (Opsional)</label><textarea name="notes" rows="2" placeholder="Contoh: Dipasang di meja kasir..." class="w-full rounded-xl border-gray-200 focus:border-[#018F8F] text-sm"></textarea></div>
                            </div>
                            <div class="bg-gray-50 px-6 py-4 flex flex-row-reverse gap-3 rounded-b-2xl">
                                <button type="submit" class="inline-flex w-full justify-center rounded-xl bg-[#018F8F] px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#017a7a] sm:ml-3 sm:w-auto transition-all">Catat Aset Keluar</button>
                                <button type="button" @click="showAddModal = false" class="inline-flex w-full justify-center rounded-xl bg-white px-6 py-2.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-all">Batal</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- MODAL EDIT ASET -->
            <div x-show="showEditModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                <div class="fixed inset-0 bg-black/50" @click="showEditModal = false"></div>
                <div class="flex min-h-full items-center justify-center p-4 text-center">
                    <div class="relative w-full max-w-lg bg-white rounded-2xl text-left shadow-xl" x-show="showEditModal" x-transition>
                        <form :action="editActionUrl" method="POST">
                            @csrf @method('PUT')
                            <div class="px-6 py-4 border-b border-gray-100 flex justify-between">
                                <h3 class="font-bold text-lg  text-gray-800">Update Status Aset</h3>
                            </div>
                            <div class="p-6 space-y-4">
                                <div class="bg-gray-50 p-3 rounded-xl border border-gray-100">
                                    <p class="text-xs text-gray-500">Aset yang diupdate:</p>
                                    <p class="font-bold text-[#018F8F]" x-text="selectedData.assetName"></p>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Keluar</label><input type="date" name="date" x-model="selectedData.date" required class="w-full rounded-xl border-gray-200 text-sm"></div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Pindah Lokasi?</label>
                                        <select name="location_id" x-model="selectedData.locId" required class="w-full rounded-xl border-gray-200 text-sm">
                                            @foreach($locations as $loc)
                                                <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Update Kondisi</label>
                                        <select name="condition" x-model="selectedData.condition" required class="w-full rounded-xl border-gray-200 text-sm">
                                            <option value="Baik">Baik</option><option value="Rusak">Rusak</option><option value="Pemeliharaan">Pemeliharaan</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Update S/N <span class="text-red-500">*</span></label>
                                        <input type="text" name="serial_number" required x-model="selectedData.sn" class="w-full rounded-xl border-gray-200 text-sm">
                                    </div>                                
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Update Jadwal Maintenance (Opsional)</label>
                                    <!-- Value diikat (x-model) agar otomatis terisi tanggal yang sudah ada di database -->
                                    <input type="date" name="next_maintenance_date" x-model="selectedData.nextMaintenance" class="w-full rounded-xl border-gray-200 text-sm">
                                </div>

                                <div><label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label><textarea name="notes" x-model="selectedData.notes" rows="2" class="w-full rounded-xl border-gray-200 text-sm"></textarea></div>
                            </div>
                            <div class="px-6 py-4 bg-gray-50 flex justify-end gap-3 rounded-b-2xl">
                                <button type="button" @click="showEditModal = false" class="px-4 py-2 bg-white border border-gray-300 rounded-xl text-sm font-bold text-gray-700">Batal</button>
                                <button type="submit" class="px-4 py-2 bg-[#018F8F] text-white rounded-xl text-sm font-bold shadow-md">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- MODAL VIEW ASET -->
            <div x-show="showViewModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                <div class="fixed inset-0 bg-black/50" @click="showViewModal = false"></div>
                <div class="flex min-h-full items-center justify-center p-4 text-center">
                    <div class="relative w-full max-w-lg bg-white rounded-2xl text-left shadow-xl" x-show="showViewModal" x-transition>
                        
                        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="font-bold text-lg text-gray-800">Detail Mutasi Aset</h3>
                            <button @click="showViewModal = false" class="text-gray-400 hover:text-gray-500"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg></button>
                        </div>
                        
                        <div class="p-6 space-y-5">
                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wider font-bold">Nama Aset</p>
                                <p class="text-base font-medium text-[#018F8F]" x-text="selectedData.assetName"></p>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-xs text-gray-500 uppercase tracking-wider font-bold">Tanggal</p>
                                    <p class="text-sm text-gray-900 mt-1" x-text="selectedData.date"></p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase tracking-wider font-bold">Lokasi Saat Ini</p>
                                    <p class="text-sm text-gray-900 mt-1" x-text="selectedData.locName"></p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase tracking-wider font-bold">Serial Number</p>
                                    <p class="text-sm text-gray-900 mt-1 font-mono bg-gray-100 inline-block px-2 py-1 rounded" x-text="selectedData.sn"></p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase tracking-wider font-bold">Kondisi</p>
                                    <p class="text-sm text-gray-900 mt-1" x-text="selectedData.condition"></p>
                                </div>
                            </div>

                            <!-- 👇 MODIFIKASI: Menampilkan info jadwal maintenance (View Modal) -->
                            <div class="p-3 rounded-lg border border-yellow-200 bg-yellow-50">
                                <p class="text-xs text-yellow-800 uppercase tracking-wider font-bold">🗓️ Jadwal Maintenance</p>
                                <p class="text-sm text-yellow-900 mt-1 font-bold" x-text="selectedData.nextMaintenance"></p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wider font-bold">Catatan / Keterangan</p>
                                <div class="mt-1 p-3 bg-gray-50 rounded-lg border border-gray-100 text-sm text-gray-700 min-h-[60px]" x-text="selectedData.notes"></div>
                            </div>
                        </div>

                        <div class="px-6 py-4 bg-gray-50 flex justify-end rounded-b-2xl">
                            <button type="button" @click="showViewModal = false" class="px-5 py-2 bg-white border border-gray-300 rounded-xl text-sm font-bold text-gray-700 hover:bg-gray-100 transition-colors">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(event, form) {
            event.preventDefault(); 
            Swal.fire({
                title: 'Yakin ingin membatalkan?',
                text: "Stok aset ini akan dikembalikan ke gudang.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444', 
                cancelButtonColor: '#6b7280',  
                confirmButtonText: 'Ya, Batalkan!',
                cancelButtonText: 'Kembali',
                customClass: {
                    popup: 'rounded-2xl', 
                    confirmButton: 'rounded-xl px-4 py-2 font-bold',
                    cancelButton: 'rounded-xl px-4 py-2 font-bold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    </script>
</x-app-layout>