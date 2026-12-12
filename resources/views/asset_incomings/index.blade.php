<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Transaksi Aset Masuk') }}
        </h2>
    </x-slot>

    <div class="py-4" x-data="{ showModal: false }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-6">

            <div class="bg-white p-4 rounded-2xl shadow-md mb-6 flex flex-col md:flex-row justify-between items-center gap-4 border border-gray-100">

                <div class="w-full md:w-1/2">
                    <h3 class="text-lg font-bold text-gray-700">Riwayat Barang Masuk</h3>
                    <p class="text-sm text-gray-500">Pencatatan penambahan stok aset dari supplier.</p>
                </div>

                <button @click="showModal = true"
                    class="bg-[#018F8F] hover:bg-[#017a7a] text-white font-semibold py-2 px-6 rounded-xl transition-all flex items-center gap-2 transform active:scale-95">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Tambah Aset Masuk
                </button>
            </div>

            <div class="bg-white overflow-hidden shadow-md rounded-2xl border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead
                            class="bg-gray-100 text-gray-800 uppercase tracking-wider font-bold text-xs border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 w-24">No.</th>
                                <th class="px-6 py-4 w-32">Tanggal</th>
                                <th class="px-6 py-4">Aset (ID & Nama)</th>
                                <th class="px-6 py-4">Supplier</th>
                                <th class="px-6 py-4 text-center">Jumlah</th>
                                <th class="px-6 py-4">Keterangan</th>
                                <th class="px-6 py-4 text-center w-24">Opsi</th> 
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($incomings as $incoming) 
                                <tr class="hover:bg-gray-100/100 transition-colors">
                                    <td class="px-6 py-4 font-mono font-bold text-gray-600">
                                        {{ $incomings->total() - $incomings->firstItem() - $loop->index + 1 }}.
                                    </td>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600">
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
                                        <span
                                            class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-green-100 text-green-700 font-bold">
                                            +{{ $incoming->quantity }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-500 text-xs text-justify">
                                        <div class="line-clamp-2">{{ $incoming->notes ?? '-' }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <form action="{{ route('asset_incomings.destroy', $incoming->id) }}"
                                            method="POST">
                                            @csrf 
                                            @method('DELETE')
                                            <button type="submit" oneclick="confirmDelete(event)"
                                                class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 bg-gray-50 rounded-lg transition"
                                                title="Hapus Transaksi">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                        Belum ada transaksi aset masuk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 border-t border-gray-200 bg-gray-100">
                    {{ $incomings->links() }}
                </div>
            </div>

            <div x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                <div class="fixed inset-0 bg-black/50 transition-opacity"
                    @click="showModal = false"></div>

                <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                    <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-2xl"
                        x-show="showModal" x-transition:enter="ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100">

                        <div
                            class="bg-gray-50 px-4 pb-4 pt-5 sm:p-6 sm:pb-4 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="text-xl font-bold leading-6 text-gray-900">Input Aset Masuk</h3>
                            <button @click="showModal = false" class="text-gray-400 hover:text-gray-500">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <form action="{{ route('asset_incomings.store') }}" method="POST">
                            @csrf
                            <div class="px-6 py-6 space-y-5">

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Masuk <span
                                                class="text-red-500">*</span></label>
                                        <input type="date" name="date" required value="{{ date('Y-m-d') }}"
                                            class="w-full rounded-xl border-gray-200 focus:border-[#018F8F] focus:ring focus:ring-[#018F8F]/20 text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Supplier <span
                                                class="text-red-500">*</span></label>
                                        <select name="supplier_id" required
                                            class="w-full rounded-xl border-gray-200 focus:border-[#018F8F] focus:ring focus:ring-[#018F8F]/20 text-sm">
                                            <option value="">-- Pilih Supplier --</option>
                                            @foreach ($suppliers as $supplier)
                                                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Aset <span
                                                class="text-red-500">*</span></label>
                                        <select name="asset_id" required
                                            class="w-full rounded-xl border-gray-200 focus:border-[#018F8F] focus:ring focus:ring-[#018F8F]/20 text-sm">
                                            <option value="">-- Cari & Pilih Aset --</option>
                                            @foreach ($assets as $asset)
                                                <option value="{{ $asset->id }}">[{{ $asset->id }}] -
                                                    {{ $asset->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah <span
                                                class="text-red-500">*</span></label>
                                        <input type="number" name="quantity" min="1" required
                                            placeholder="Contoh: 5"
                                            class="w-full rounded-xl border-gray-200 focus:border-[#018F8F] focus:ring focus:ring-[#018F8F]/20 text-sm">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan
                                        (Opsional)</label>
                                    <textarea name="notes" rows="2" placeholder="Contoh: Pembelian baru untuk stok gudang..."
                                        class="w-full rounded-xl border-gray-200 focus:border-[#018F8F] focus:ring focus:ring-[#018F8F]/20 text-sm"></textarea>
                                </div>

                            </div>

                            <div class="bg-gray-50 px-6 py-4 flex flex-row-reverse gap-3 rounded-b-2xl">
                                <button type="submit"
                                    class="inline-flex w-full justify-center rounded-xl bg-[#018F8F] px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#017a7a] sm:ml-3 sm:w-auto transition-all">
                                    Simpan Transaksi & Update Stok
                                </button>
                                <button type="button" @click="showModal = false"
                                    class="inline-flex w-full justify-center rounded-xl bg-white px-6 py-2.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-all">
                                    Batal
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function confirmDelete(event) {
            // Nahan form biar gak langsung ke-submit
            event.preventDefault();

            // Nyari elemen form tempat tombol ini berada
            const form = event.target.closest('form');

            Swal.fire({
                title: 'Yakin ingin membatalkan?',
                text: "Stok aset akan dikurangi kembali secara otomatis.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444', // Warna merah Tailwind (red-500)
                cancelButtonColor: '#6b7280', // Warna abu-abu Tailwind (gray-500)
                confirmButtonText: 'Ya, Batalkan!',
                cancelButtonText: 'Kembali',
                customClass: {
                    popup: 'rounded-2xl', // Biar sudut popup-nya melengkung ngikutin tema aplikasi lo
                    confirmButton: 'rounded-xl px-4 py-2 font-bold',
                    cancelButton: 'rounded-xl px-4 py-2 font-bold'
                }
            }).then((result) => {
                // Kalau user klik tombol konfirmasi merah
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    </script>
</x-app-layout>
