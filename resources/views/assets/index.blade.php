<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Aset IT') }}
        </h2>
    </x-slot>

    <div class="py-4" x-data="{ 
        showModal: {{$errors->any() ? 'true' : 'false'}},
        showViewModal: false,
        isEdit: false,
        modalTitle: 'Tambah Aset Baru',
        formAction: '{{ route('assets.store') }}',
        imagePreview: null,
        
        // Data yang dilihat di modal View
        viewData: {}, 

        // Data form untuk diikat (binding) ke inputan
        formData: {
            name: '',
            category_id: '',
            unit_id: '',
            min_stock: 0,
            description: ''
        },

        fileChosen(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.imagePreview = e.target.result;
                };
                reader.readAsDataURL(file);
            } else {
                this.imagePreview = null;
            }
        },

        openAddModal() {
            this.isEdit = false;
            this.modalTitle = 'Tambah Aset Baru';
            this.formAction = '{{ route('assets.store') }}';
            this.formData = { name: '', category_id: '', unit_id: '', min_stock: 0, description: '' };
            this.imagePreview = null;
            document.getElementById('file-upload').value = '';
            this.showModal = true;
        },

        openEditModal(asset, updateUrl) {
            this.isEdit = true;
            this.modalTitle = 'Edit Aset: ' + asset.id;
            this.formAction = updateUrl;
            this.formData = {
                name: asset.name,
                category_id: asset.category_id,
                unit_id: asset.unit_id,
                min_stock: asset.min_stock,
                description: asset.description || ''
            };
            this.imagePreview = asset.image; // Tampilkan gambar lama jika ada
            document.getElementById('file-upload').value = '';
            this.showModal = true;
        },

        closeModal() {
            this.showModal = false;
            setTimeout(() => {
                this.imagePreview = null;
                document.getElementById('file-upload').value = ''; 
            }, 300);
        },

        openViewModal(data) {
            this.viewData = data;
            this.showViewModal = true;
        }
    }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-6">
            
            <div class="bg-white p-4 rounded-2xl shadow-md mb-6 flex flex-col md:flex-row justify-between items-center gap-4 border border-gray-100">
                <div class="w-full md:w-1/2">

                <form action="{{ route('assets.index') }}" method="GET">
                    <div class="flex items-center gap-2">
                        <div class="relative flex-1 w-full">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari aset (nama, kode)..." 
                                class="pl-10 pr-4 py-2 w-full border-gray-200 rounded-xl focus:border-[#018F8F] focus:ring focus:ring-[#018F8F]/20 transition-all text-sm">
                        </div> 
                        <button type="submit" class="bg-gray-800 hover:bg-gray-700 text-white px-7 py-2 rounded-xl text-sm font-semibold transition-colors flex items-center justify-center shrink-0">
                            Cari
                        </button> 
                    </div>       
                </form>
                </div>

                <button @click="openAddModal()" 
                    class="bg-[#018F8F] hover:bg-[#017a7a] text-white font-semibold py-2 px-6 rounded-xl transition-all flex items-center gap-2 transform active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 16.875h3.375m0 0h3.375m-3.375 0V13.5m0 3.375v3.375M6 10.5h2.25a2.25 2.25 0 0 0 2.25-2.25V6a2.25 2.25 0 0 0-2.25-2.25H6A2.25 2.25 0 0 0 3.75 6v2.25A2.25 2.25 0 0 0 6 10.5Zm0 9.75h2.25A2.25 2.25 0 0 0 10.5 18v-2.25a2.25 2.25 0 0 0-2.25-2.25H6a2.25 2.25 0 0 0-2.25 2.25V18A2.25 2.25 0 0 0 6 20.25Zm9.75-9.75H18a2.25 2.25 0 0 0 2.25-2.25V6A2.25 2.25 0 0 0 18 3.75h-2.25A2.25 2.25 0 0 0 13.5 6v2.25a2.25 2.25 0 0 0 2.25 2.25Z" /></svg>
                    Tambah Aset
                </button>
            </div>

            <div class="bg-white overflow-hidden shadow-md rounded-2xl border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead class="bg-gray-100 text-gray-800 tracking-wider uppercase font-bold text-xs border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-4">No.</th>
                                <th class="px-6 py-4">Nama Aset</th>
                                <th class="px-6 py-4">Kategori</th>
                                <th class="px-6 py-4 text-center">Stok</th>
                                <th class="px-6 py-4 text-center">Opsi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($assets as $asset)
                            <tr class="hover:bg-gray-100/100 transition-colors">
                                <td class="px-6 py-4 font-mono text-xs font-bold text-gray-600">
                                    {{ $assets->firstItem() + $loop->index }}.
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        <div class="h-12 w-12 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden border border-gray-200 shrink-0">
                                            @if($asset->image)
                                                <img src="{{ asset('storage/' . $asset->image) }}" alt="{{ $asset->name }}" class="h-full w-full object-cover">
                                            @else
                                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="font-bold text-gray-800">{{ $asset->name }}</div>
                                            <div class="text-xs text-[#018F8F] font-mono">{{ $asset->id }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="bg-gray-100 text-gray-700 py-1 px-3 rounded-full text-xs font-semibold border border-gray-200">
                                        {{ $asset->category->name ?? 'Tanpa Kategori' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-mono text-xs text-center font-bold text-gray-700">
                                    {{ $asset->stock }} {{ $asset->unit->name ?? '' }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        
                                        @php
                                            $detailData = [
                                                'id' => $asset->id,
                                                'name' => $asset->name,
                                                'category_id' => $asset->category_id,
                                                'category' => $asset->category->name ?? 'Tanpa Kategori', 
                                                'unit_id' => $asset->unit_id,
                                                'unit' => $asset->unit->name ?? '-',
                                                'stock' => $asset->stock,
                                                'min_stock' => $asset->min_stock,
                                                'description' => $asset->description,
                                                'image' => $asset->image ? asset('storage/' . $asset->image) : null
                                            ];
                                        @endphp
                                        
                                        <button @click='openViewModal(@json($detailData))' 
                                            class="p-2 text-gray-400 hover:text-blue-700 hover:bg-blue-100 bg-gray-50 rounded-lg transition" title="Lihat Detail">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </button>

                                        <button @click='openEditModal(@json($detailData), "{{ route('assets.update', $asset->id) }}")' 
                                            class="p-2 text-gray-400 hover:text-yellow-600 hover:bg-yellow-50 bg-gray-50 rounded-lg transition" title="Edit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>                                        </button>
                                        </button>

                                        @if($asset->incomings->isEmpty() && $asset->outgoings->isEmpty())
                                            <form action="{{ route('assets.destroy', $asset->id) }}" method="POST" class="inline delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-gray-400 hover:text-red-700 transition-colors hover:bg-red-50 p-2 bg-gray-50 rounded-lg" title="Hapus Aset">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>                                            </button>
                                            </form>
                                        @else
                                        <span class="text-gray-300 bg-gray-50 p-2 rounded-lg cursor-not-allowed inline-flex" title="Terkunci: Aset ini memiliki histori mutasi">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                        </span>
                                        @endif
                                        
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                    Belum ada data aset. Silakan tambah data baru. 
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-100">
                    {{ $assets->links() }}
                </div>
            </div>

            <div x-show="showViewModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                <div class="fixed inset-0 bg-black/50 transition-opacity" @click="showViewModal = false"></div>
                <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                    <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-2xl"
                        x-show="showViewModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100">
                        
                        <div class="bg-gray-50 px-4 pb-4 pt-5 sm:p-6 sm:pb-4 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="text-xl font-bold leading-6 text-gray-900">Detail Informasi Aset</h3>
                            <button @click="showViewModal = false" class="text-gray-400 hover:text-gray-500 transition-colors">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>
                        <div class="px-6 py-6 space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div class="col-span-1">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Foto Aset</label>
                                    <div class="w-full h-48 rounded-xl border border-gray-200 overflow-hidden bg-gray-50 flex items-center justify-center">
                                        <template x-if="viewData.image">
                                            <img :src="viewData.image" class="w-full h-full object-cover shadow-sm">
                                        </template>
                                        <template x-if="!viewData.image">
                                            <svg class="h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </template>
                                    </div>
                                </div>
                                <div class="col-span-1 md:col-span-2 space-y-4">
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">ID Aset</label>
                                            <div class="font-mono font-bold text-[#018F8F]" x-text="viewData.id"></div>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Kategori</label>
                                            <div class="font-medium text-gray-800" x-text="viewData.category"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Nama Barang</label>
                                        <div class="font-bold text-lg text-gray-900" x-text="viewData.name"></div>
                                    </div>
                                    <div class="grid grid-cols-3 gap-4 p-4 bg-gray-50 rounded-xl border border-gray-100">
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Stok Saat Ini</label>
                                            <div class="font-bold text-gray-800 text-lg">
                                                <span x-text="viewData.stock"></span> <span class="text-sm font-normal text-gray-500" x-text="viewData.unit"></span>
                                            </div>
                                        </div>
                                        <div class="col-span-2">
                                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Stok Minimal</label>
                                            <div class="font-medium text-gray-800">
                                                <span x-text="viewData.min_stock"></span> <span class="text-sm font-normal text-gray-500" x-text="viewData.unit"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-span-1 md:col-span-3 pt-2">
                                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Deskripsi Lengkap</label>
                                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 text-sm text-gray-700 whitespace-pre-wrap" x-text="viewData.description"></div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-6 py-4 flex flex-row-reverse gap-3 rounded-b-2xl">
                            <button type="button" @click="showViewModal = false" class="inline-flex w-full justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-all">Tutup Panel</button>
                        </div>
                    </div>
                </div>
            </div>

            <div x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                <div class="fixed inset-0 bg-black/50 transition-opacity" @click="closeModal()"></div>
                <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                    <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-2xl"
                        x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100">
                        
                        <div class="bg-gray-50 px-4 pb-4 pt-5 sm:p-6 sm:pb-4 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="text-xl font-bold leading-6 text-gray-900" x-text="modalTitle"></h3>
                            <button @click="closeModal()" class="text-gray-400 hover:text-gray-500 transition-colors">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>

                        <form :action="formAction" method="POST" enctype="multipart/form-data">
                            @csrf
                            <template x-if="isEdit">
                                <input type="hidden" name="_method" value="PUT">
                            </template>
                            
                            <div class="px-6 py-6 space-y-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="col-span-1">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Aset (Opsional)</label>
                                        <div class="relative flex flex-col items-center justify-center w-full h-48 rounded-xl border-2 border-dashed border-gray-300 hover:border-[#018F8F] hover:bg-[#018F8F]/5 transition-colors overflow-hidden group cursor-pointer bg-gray-50">
                                            <template x-if="imagePreview">
                                                <div class="absolute inset-0 w-full h-full">
                                                    <img :src="imagePreview" class="w-full h-full object-cover" />
                                                    <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity">
                                                        <span class="text-white text-sm font-semibold bg-black/50 px-3 py-1 rounded-lg">Ganti Foto</span>
                                                    </div>
                                                </div>
                                            </template>
                                            <div class="text-center" x-show="!imagePreview">
                                                <svg class="mx-auto h-10 w-10 text-gray-400 group-hover:text-[#018F8F] transition-colors" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M1.5 6a2.25 2.25 0 012.25-2.25h16.5A2.25 2.25 0 0122.5 6v12a2.25 2.25 0 01-2.25 2.25H3.75A2.25 2.25 0 011.5 18V6zM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0021 18v-1.94l-2.69-2.689a1.5 1.5 0 00-2.12 0l-.88.879.97.97a.75.75 0 11-1.06 1.06l-5.16-5.159a1.5 1.5 0 00-2.12 0L3 16.061zm10.125-7.81a1.125 1.125 0 112.25 0 1.125 1.125 0 01-2.25 0z" clip-rule="evenodd" /></svg>
                                                <div class="mt-2 text-sm text-gray-600">
                                                    <span class="font-semibold text-[#018F8F]">Klik untuk Upload</span>
                                                </div>
                                                <p class="text-xs text-gray-500 mt-1">PNG, JPG max 2MB</p>
                                            </div>
                                            <input id="file-upload" name="image" type="file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/png, image/jpeg, image/jpg" @change="fileChosen">
                                        </div>
                                    </div>

                                    <div class="col-span-1 space-y-4">
                                        <div>
                                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Barang</label>
                                            <input type="text" name="name" id="name" x-model="formData.name" placeholder="Contoh: Monitor LG 24 Inch" class="w-full rounded-xl bg-gray-50 border-gray-200 focus:border-[#018F8F] focus:ring focus:ring-[#018F8F]/20 text-sm" required>
                                            
                                            @error('name')
                                                <p class="text-red-500 text-xs mt-1 font-semibold">{{$message}}</p>
                                            @enderror
                                        </div>
                                        <div>
                                            <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                                            <select name="category_id" id="category" x-model="formData.category_id" class="w-full rounded-xl bg-gray-50 border-gray-200 focus:border-[#018F8F] focus:ring focus:ring-[#018F8F]/20 text-sm" required>
                                                <option value="">-- Pilih Kategori --</option>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label for="unit" class="block text-sm font-medium text-gray-700 mb-1">Satuan</label>
                                                <select name="unit_id" id="unit" x-model="formData.unit_id" class="w-full rounded-xl bg-gray-50 border-gray-200 focus:border-[#018F8F] focus:ring focus:ring-[#018F8F]/20 text-sm" required>
                                                    <option value="">-- Pilih --</option>
                                                    @foreach($units as $unit)
                                                        <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div>
                                                <label for="min_stock" class="block text-sm font-medium text-gray-700 mb-1">Stok Min.</label>
                                                <input type="number" name="min_stock" id="min_stock" x-model="formData.min_stock" min="1" value="2" required class="w-full rounded-xl bg-gray-50 border-gray-200 focus:border-[#018F8F] focus:ring focus:ring-[#018F8F]/20 text-sm">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-span-1 md:col-span-2">
                                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                                        <textarea name="description" id="description" x-model="formData.description" rows="3" placeholder="Spesifikasi singkat aset..." class="w-full rounded-xl bg-gray-50 border-gray-200 focus:border-[#018F8F] focus:ring focus:ring-[#018F8F]/20 text-sm"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 px-6 py-4 flex flex-row-reverse gap-3 rounded-b-2xl">
                                <button type="submit" class="inline-flex w-full justify-center rounded-xl bg-[#018F8F] px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#017a7a] sm:ml-3 sm:w-auto transition-all">
                                    <span x-text="isEdit ? 'Update Data' : 'Simpan Data'"></span>
                                </button>
                                <button type="button" @click="closeModal()" class="inline-flex w-full justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-all">Batal</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
    
        </div>
    </div>
</x-app-layout>