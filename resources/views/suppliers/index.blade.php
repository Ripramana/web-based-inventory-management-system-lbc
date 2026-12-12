<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Supplier') }}
        </h2>
    </x-slot>

    <div class="py-4" x-data="{ 
        showModal: false, 
        isEdit: false,
        modalTitle: 'Tambah Supplier Baru',
        formAction: '{{ route('suppliers.store') }}',
        formData: {
            name: '',
            telephone: '', 
            address: ''
        },
        
        openAddModal() {
            this.showModal = true;
            this.isEdit = false;
            this.modalTitle = 'Tambah Supplier Baru';
            this.formAction = '{{ route('suppliers.store') }}';
            this.formData = { name: '', telephone: '', address: '' };
        },

        openEditModal(id, name, telephone, address, updateUrl) {
            this.showModal = true;
            this.isEdit = true;
            this.modalTitle = 'Edit Supplier: ' + id;
            this.formAction = updateUrl;
            this.formData = { name: name, telephone: telephone || '', address: address || '' };
        }
    }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-6">
            
            <div class="bg-white p-4 rounded-2xl shadow-md mb-6 flex flex-col md:flex-row justify-between items-center gap-4 border border-gray-100">
                
                <div class="w-full md:w-1/2">
                    <form action="{{ route('suppliers.index') }}" method="GET">
                        <div class="flex items-center gap-2"> 
                            <div class="relative flex-1 w-full">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                </div>
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari ID atau nama supplier..." 
                                    class="pl-10 pr-4 py-2 w-full border-gray-200 rounded-xl focus:border-[#018F8F] focus:ring focus:ring-[#018F8F]/20 transition-all text-sm"
                                >
                            </div>
                            <button type="submit" class="bg-gray-800 hover:bg-gray-700 text-white px-7 py-2 rounded-xl text-sm font-semibold transition-colors flex items-center justify-center shrink-0">
                                Cari
                            </button>
                        </div>
                    </form>
                </div>

                <button @click="openAddModal()" class="bg-[#018F8F] hover:bg-[#017a7a] text-white font-semibold py-2 px-6 rounded-xl transition-all flex items-center gap-2 transform active:scale-95">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    Tambah Supplier
                </button>
            </div>

            <div class="bg-white overflow-hidden shadow-md rounded-2xl border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead class="bg-gray-100 text-gray-800 tracking-wider uppercase font-bold text-xs border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 w-16">No.</th>
                                <th class="px-6 py-4 w-32">ID Supplier</th>
                                <th class="px-6 py-4 w-1/4">Nama Supplier</th>
                                <th class="px-6 py-4 w-40">No. Telepon</th>
                                <th class="px-6 py-4">Alamat</th>
                                <th class="px-6 py-4 text-center w-32">Opsi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($suppliers as $supplier)
                            <tr class="hover:bg-gray-100/100 transition-colors">
                                <td class="px-6 py-4 font-mono text-xs font-bold text-gray-600">
                                    {{ $suppliers->firstItem() + $loop->index }}.
                                </td>
                                <td class="px-6 py-4 font-mono text-xs font-bold text-[#018F8F]"> 
                                    {{ $supplier->id }}
                                </td>
                                <td class="px-6 py-4 font-bold text-gray-800">
                                    {{ $supplier->name }}
                                </td>
                                <td class="px-6 py-4 text-gray-500 font-mono text-xs"> 
                                    {{ $supplier->telephone ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-gray-500 text-justify"> 
                                    <div class="line-clamp-2">
                                        {{ $supplier->address ?? '-' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        
                                        <button @click="openEditModal('{{ $supplier->id }}', '{{ addslashes($supplier->name) }}', '{{ addslashes($supplier->telephone) }}', '{{ addslashes($supplier->address) }}', '{{ route('suppliers.update', $supplier->id) }}')" 
                                            class="p-2 text-gray-400 hover:text-yellow-600 hover:bg-yellow-50 bg-gray-50 rounded-lg transition" title="Edit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>                                        
                                        </button>

                                        @if ($supplier->incomings->isEmpty())
                                        <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST" class="inline delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 bg-gray-50 rounded-lg transition" title="Hapus">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                        @else
                                        <span class="text-gray-300 bg-gray-50 p-2 rounded-lg cursor-not-allowed inline-flex" title="Terkunci: Supplier ini sedang digunakan oleh data Aset Masuk.">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    Belum ada data supplier. Silakan tambah data baru.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-100">
                    {{ $suppliers->links() }}
                </div>
            </div>

            <div x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                <div class="fixed inset-0 bg-black/50 transition-opacity" @click="showModal = false"></div>

                <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                    <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg"
                        x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100">
                        
                        <div class="bg-gray-50 px-4 pb-4 pt-5 sm:p-6 sm:pb-4 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="text-xl font-bold leading-6 text-gray-900" x-text="modalTitle"></h3>
                            <button @click="showModal = false" class="text-gray-400 hover:text-gray-500">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>

                        <form :action="formAction" method="POST">
                            @csrf
                            <template x-if="isEdit">
                                <input type="hidden" name="_method" value="PUT">
                            </template>

                            <div class="px-6 py-6 space-y-4">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Supplier</label>
                                    <input type="text" name="name" id="name" x-model="formData.name" placeholder="Contoh: PT. Bintang Jaya IT"
                                        class="w-full rounded-xl bg-gray-50 border-gray-300 focus:border-[#018F8F] focus:ring focus:ring-[#018F8F]/20 text-sm" required>
                                    <p class="mt-1 text-xs text-gray-500">
                                        <span x-show="!isEdit">ID akan digenerate otomatis (misal: SUP-001).</span>
                                    </p>
                                </div>
                                
                                <div>
                                    <label for="telephone" class="block text-sm font-medium text-gray-700 mb-1">No. Telepon / WA</label>
                                    <input type="text" name="telephone" id="telephone" required x-model="formData.telephone" placeholder="Contoh: 08123456789" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                        class="w-full rounded-xl bg-gray-50 border-gray-300 focus:border-[#018F8F] focus:ring focus:ring-[#018F8F]/20 text-sm">
                                </div>
                                
                                <div>
                                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                                    <textarea name="address" id="address" x-model="formData.address" rows="3" placeholder="Alamat lengkap supplier atau vendor..."
                                        class="w-full rounded-xl bg-gray-50 border-gray-300 focus:border-[#018F8F] focus:ring focus:ring-[#018F8F]/20 text-sm"></textarea>
                                </div>
                            </div>

                            <div class="bg-gray-50 px-6 py-4 flex flex-row-reverse gap-3 rounded-b-2xl">
                                <button type="submit" class="inline-flex w-full justify-center rounded-xl bg-[#018F8F] px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#017a7a] sm:ml-3 sm:w-auto transition-all">
                                    <span x-text="isEdit ? 'Update Data' : 'Simpan Data'"></span>
                                </button>
                                <button type="button" @click="showModal = false" class="inline-flex w-full justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-all">
                                    Batal
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>