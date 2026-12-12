<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Logbook Pengadaan IT') }}
        </h2>
    </x-slot>

    <div class="py-4" x-data="{
        showAddModal: false,
        showViewModal: false,
        showEditModal: false,
        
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

            <div class="bg-white p-4 rounded-2xl shadow-md mb-6 flex flex-col md:flex-row justify-between items-center gap-4 border border-gray-100">
                <form action="{{ route('procurements.index') }}" method="GET" class="w-full md:w-3/4 flex flex-col md:flex-row gap-3">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama barang atau spesifikasi..." class="pl-10 py-2 w-full rounded-xl border-gray-200 focus:border-[#018F8F] text-sm">
                    </div>

                    <select name="status" class="rounded-xl border-gray-200 text-sm focus:border-[#018F8F] py-2">
                        <option value="">Semua Status</option>
                        <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>⏳ Menunggu</option>
                        <option value="Diproses" {{ request('status') == 'Diproses' ? 'selected' : '' }}>🔄 Diproses</option>
                        <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>✅ Selesai</option>
                        <option value="Dibatalkan" {{ request('status') == 'Dibatalkan' ? 'selected' : '' }}>❌ Dibatalkan</option> 
                    </select>

                    <button type="submit" class="bg-gray-800 hover:bg-gray-700 text-white px-5 py-2 rounded-xl text-sm font-semibold transition-colors">Filter</button>
                    @if(request()->has('search') || request()->has('status'))
                        <a href="{{ route('procurements.index') }}" class="px-4 py-2 text-sm text-gray-600 hover:text-black bg-gray-100 hover:bg-gray-200 rounded-xl font-medium">Reset</a>
                    @endif
                </form>

                <button @click="showAddModal = true" class="bg-[#018F8F] hover:bg-[#017a7a] text-white font-semibold py-2 px-6 rounded-xl shadow-md transition-all flex items-center gap-2 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Ajukan Pembelian
                </button>
            </div>

            <div class="bg-white overflow-hidden shadow-md rounded-2xl border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead class="bg-gray-100 text-gray-800 uppercase tracking-wider font-bold text-xs border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 w-16">No.</th>
                                <th class="px-6 py-4">Tanggal Pengajuan</th>
                                <th class="px-6 py-4 w-32 md:w-48">Nama Barang</th>
                                <!-- Tambah Supplier -->
                                <th class="px-6 py-4">Supplier</th>
                                <th class="px-6 py-4 text-center">Jumlah</th>
                                <th class="px-6 py-4">Diajukan Oleh</th>
                                <th class="px-6 py-4 text-center">Status</th>
                                <th class="px-6 py-4 text-center w-32">Opsi</th> 
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($procurements as $proc)
                            <tr class="hover:bg-gray-100/100 transition-colors">
                                <td class="px-6 py-4 font-mono font-bold text-gray-600">
                                    {{ $procurements->total() - $procurements->firstItem() - $loop->index + 1 }}.
                                </td>
                                <td class="px-6 py-4 text-gray-600">{{ $proc->created_at->format('d M Y, H:i') }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-[#018F8F] w-32 md:w-40 lg:w-48 whitespace-normal break-all overflow-hidden">
                                        {{ $proc->item_name }}
                                    </div>
                                </td>
                                <!-- Data Supplier -->
                                <td class="px-6 py-4 text-gray-800 font-medium">
                                    {{ $proc->supplier->name ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-center font-bold">{{ $proc->quantity }}</td>
                                <td class="px-6 py-4 text-gray-800">{{ $proc->user->name ?? 'Unknown' }}</td>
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
                                
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <!-- Tombol View Detail -->
                                        <button @click="openView({
                                            date: '{{ $proc->created_at->format('d M Y, H:i') }}', 
                                            itemName: '{{ addslashes($proc->item_name) }}',
                                            supplier: '{{ addslashes($proc->supplier->name ?? '-') }}',
                                            qty: '{{ $proc->quantity }}', 
                                            status: '{{ $proc->status }}',
                                            specs: '{{ str_replace(["\r\n", "\r", "\n"], '\n', addslashes($proc->specifications ?? '-')) }}', 
                                            notes: '{{ str_replace(["\r\n", "\r", "\n"], '\n', addslashes($proc->notes ?? '-')) }}', 
                                            user: '{{ addslashes($proc->user->name ?? '-') }}'
                                        })" class="p-2 text-gray-400 hover:text-[#018F8F] hover:bg-blue-100 bg-gray-50 rounded-lg transition">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                        </button>

                                        <!-- Tombol Edit -->
                                        <button @click="openEdit({
                                            itemName: '{{ addslashes($proc->item_name) }}', 
                                            supplierId: '{{ $proc->supplier_id }}',
                                            qty: '{{ $proc->quantity }}', 
                                            status: '{{ $proc->status }}',
                                            specs: '{{ str_replace(["\r\n", "\r", "\n"], '\n', addslashes($proc->specifications ?? '')) }}', 
                                            notes: '{{ str_replace(["\r\n", "\r", "\n"], '\n', addslashes($proc->notes ?? '')) }}'
                                        }, '{{ route('procurements.update', $proc->id) }}')" class="p-2 text-gray-400 hover:text-yellow-600 hover:bg-yellow-50 bg-gray-50 rounded-lg transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </button>

                                        <!-- Tombol Hapus -->
                                        <form action="{{ route('procurements.destroy', $proc->id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="button" onclick="confirmDelete(event, this.closest('form'))" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 bg-gray-50 rounded-lg transition">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td> 
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="px-6 py-8 text-center text-gray-500">Belum ada data pengajuan pengadaan barang.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-100">
                    {{ $procurements->links() }}
                </div>
            </div>

            <!-- MODAL TAMBAH PENGAJUAN -->
            <div x-show="showAddModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                <div class="fixed inset-0 bg-black/50" @click="showAddModal = false"></div>
                <div class="flex min-h-full items-center justify-center p-4">
                    <div class="relative w-full max-w-2xl bg-white rounded-2xl text-left shadow-xl" x-show="showAddModal" x-transition>
                        <div class="px-6 py-4 border-b border-gray-100 flex justify-between">
                            <h3 class="font-bold text-lg">Buat Pengajuan Barang</h3>
                            <button @click="showAddModal = false" class="text-gray-400 hover:text-gray-500"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg></button>
                        </div>
                        <form action="{{ route('procurements.store') }}" method="POST">
                            @csrf
                            <div class="p-6 space-y-4">
                                <div class="grid grid-cols-3 gap-4">
                                    <div class="col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Barang <span class="text-red-500">*</span></label>
                                        <input type="text" name="item_name" required placeholder="Contoh: Router Mikrotik RB750Gr3" class="w-full rounded-xl border-gray-200 focus:border-[#018F8F] text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah <span class="text-red-500">*</span></label>
                                        <input type="number" name="quantity" min="1" required placeholder="1" class="w-full rounded-xl border-gray-200 focus:border-[#018F8F] text-sm">
                                    </div>
                                </div>
                                <!-- Dropdown Pilih Supplier -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Supplier Pembelian <span class="text-red-500">*</span></label>
                                    <select name="supplier_id" required class="w-full rounded-xl border-gray-200 focus:border-[#018F8F] text-sm">
                                        <option value="">-- Pilih Supplier Tujuan --</option>
                                        @if(isset($suppliers))
                                            @foreach($suppliers as $supplier)
                                                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Spesifikasi Lengkap</label>
                                    <textarea name="specifications" rows="3" placeholder="Contoh: RAM 256MB, CPU Dual Core, Port Gigabit..." class="w-full rounded-xl border-gray-200 focus:border-[#018F8F] text-sm"></textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Alasan / Catatan</label>
                                    <textarea name="notes" rows="2" placeholder="Contoh: Untuk mengganti router di area Lobby yang rusak..." class="w-full rounded-xl border-gray-200 focus:border-[#018F8F] text-sm"></textarea>
                                </div>
                            </div>
                            <div class="px-6 py-4 bg-gray-50 flex justify-end gap-3 rounded-b-2xl">
                                <button type="button" @click="showAddModal = false" class="px-4 py-2 bg-white border border-gray-300 rounded-xl text-sm font-bold text-gray-700">Batal</button>
                                <button type="submit" class="px-4 py-2 bg-[#018F8F] text-white rounded-xl text-sm font-bold">Kirim Pengajuan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- MODAL EDIT PENGAJUAN -->
            <div x-show="showEditModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                <div class="fixed inset-0 bg-black/50" @click="showEditModal = false"></div>
                <div class="flex min-h-full items-center justify-center p-4">
                    <div class="relative w-full max-w-2xl bg-white rounded-2xl text-left shadow-xl" x-show="showEditModal" x-transition>
                        <form :action="editActionUrl" method="POST">
                            @csrf @method('PUT')
                            <div class="px-6 py-4 border-b border-gray-100 flex justify-between">
                                <h3 class="font-bold text-lg">Update Logbook Pengadaan</h3>
                            </div>
                            <div class="p-6 space-y-4">
                                <div class="grid grid-cols-4 gap-4">
                                    <div class="col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Barang <span class="text-red-500">*</span></label>
                                        <input type="text" name="item_name" x-model="selectedData.itemName" required class="w-full rounded-xl border-gray-200 text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah</label>
                                        <input type="number" name="quantity" x-model="selectedData.qty" required class="w-full rounded-xl border-gray-200 text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Update Status</label>
                                        <select name="status" x-model="selectedData.status" required class="w-full rounded-xl border-gray-200 text-sm font-bold text-[#018F8F]">
                                            <option value="Menunggu">Menunggu</option>
                                            <option value="Diproses">Diproses</option>
                                            <option value="Selesai">Selesai</option>
                                            <option value="Dibatalkan">Dibatalkan</option>
                                        </select>
                                    </div>
                                </div>
                                <!-- Dropdown Edit Supplier -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Update Supplier</label>
                                    <select name="supplier_id" x-model="selectedData.supplierId" required class="w-full rounded-xl border-gray-200 text-sm focus:border-[#018F8F]">
                                        <option value="">-- Pilih Supplier Tujuan --</option>
                                        @if(isset($suppliers))
                                            @foreach($suppliers as $supplier)
                                                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Spesifikasi Lengkap</label>
                                    <textarea name="specifications" x-model="selectedData.specs" rows="3" class="w-full rounded-xl border-gray-200 text-sm"></textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                                    <textarea name="notes" x-model="selectedData.notes" rows="2" class="w-full rounded-xl border-gray-200 text-sm"></textarea>
                                </div>
                            </div>
                            <div class="px-6 py-4 bg-gray-50 flex justify-end gap-3 rounded-b-2xl">
                                <button type="button" @click="showEditModal = false" class="px-4 py-2 bg-white border border-gray-300 rounded-xl text-sm font-bold text-gray-700">Batal</button>
                                <button type="submit" class="px-4 py-2 bg-[#018F8F] text-white rounded-xl text-sm font-bold">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- MODAL VIEW DETAIL -->
            <div x-show="showViewModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                <div class="fixed inset-0 bg-black/50" @click="showViewModal = false"></div>
                <div class="flex min-h-full items-center justify-center p-4">
                    <div class="relative w-full max-w-lg bg-white rounded-2xl text-left shadow-xl" x-show="showViewModal" x-transition>
                        <div class="px-6 py-4 border-b border-gray-100 flex justify-between">
                            <h3 class="font-bold text-lg text-[#242626]">Detail Pengadaan</h3>
                            <button @click="showViewModal = false" class="text-gray-400 hover:text-gray-500"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg></button>
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div><p class="text-xs text-gray-400 font-bold uppercase">Nama Barang</p><p class="font-bold text-[#018F8F]" x-text="selectedData.itemName"></p></div>
                                <div><p class="text-xs text-gray-400 font-bold uppercase">Status Saat Ini</p><p class="font-bold text-[#242626]" x-text="selectedData.status"></p></div>
                                <!-- Data Detail Supplier -->
                                <div><p class="text-xs text-gray-400 font-bold uppercase">Supplier Tujuan</p><p class="font-bold text-gray-800" x-text="selectedData.supplier"></p></div>
                                <div><p class="text-xs text-gray-400 font-bold uppercase">Jumlah</p><p class="text-sm font-bold text-gray-800" x-text="selectedData.qty"></p></div>
                            </div>
                            <div class="bg-gray-50 p-3 rounded-lg border border-gray-200">
                                <p class="text-xs text-gray-400 font-bold uppercase mb-1">📝 Spesifikasi / Kebutuhan</p>
                                <p class="text-sm text-gray-700 whitespace-pre-line" x-text="selectedData.specs"></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 font-bold uppercase">Catatan</p>
                                <p class="text-sm text-gray-700 whitespace-pre-line" x-text="selectedData.notes"></p>
                            </div>
                        </div>
                        <div class="px-6 py-4 bg-gray-50 flex justify-end rounded-b-2xl">
                            <button type="button" @click="showViewModal = false" class="px-5 py-2 bg-white border border-gray-300 rounded-xl text-sm font-bold text-gray-700">Tutup</button>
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
                title: 'Hapus Logbook?',
                text: "Data pengajuan ini akan dihapus permanen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444', 
                cancelButtonColor: '#6b7280',  
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-4 py-2 font-bold', cancelButton: 'rounded-xl px-4 py-2 font-bold' }
            }).then((result) => {
                if (result.isConfirmed) { form.submit(); }
            });
        }
    </script>
</x-app-layout>