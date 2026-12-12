<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Hak Akses / Role') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8" x-data="{ showAddModal: false }">

            <div class="bg-white p-4 rounded-2xl shadow-md mb-6 flex flex-col md:flex-row justify-between items-center gap-4 border border-gray-100">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Daftar Hak Akses</h3>
                    <p class="text-sm text-gray-500">Kelola role dan deskripsi untuk pengguna sistem.</p>
                </div>
                <button @click="showAddModal = true" class="bg-[#018F8F] hover:bg-[#016F6F] text-white font-bold py-2.5 px-6 rounded-xl shadow-md transition-all flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Role
                </button>
            </div>

            <div class="bg-white overflow-hidden shadow-md rounded-2xl border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead class="bg-gray-100 text-gray-800 uppercase tracking-wider font-bold text-xs border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 w-16 text-center">No</th>
                                <th class="px-6 py-4 w-56">Nama Role</th>
                                <th class="px-6 py-4">Deskripsi</th>
                                <th class="px-6 py-4 w-32 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($roles as $role)
                                <tr class="hover:bg-gray-50 transition-colors" x-data="{ showEditModal: false }">
                                    <td class="px-6 py-4 font-mono font-bold text-gray-600 text-center">
                                        {{ $roles->firstItem() + $loop->index }}.
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center justify-center px-4 py-1 rounded-full bg-[#018F8F]/10 text-[#018F8F] font-bold tracking-wide">
                                            {{ $role->name }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-500">
                                        {{ $role->description ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center gap-3">
                                            <button @click="showEditModal = true" class="text-gray-400 hover:text-blue-500 transition-colors hover:bg-blue-100 bg-gray-50 p-2 rounded-lg" title="Edit Role">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </button>

                                            @if($role->users->isEmpty())
                                                <form action="{{ route('roles.destroy', $role->id) }}" method="POST" class="inline delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-500 hover:text-red-700 transition-colors bg-red-50 p-2 rounded-lg" title="Hapus Role">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-gray-300 bg-gray-50 p-2 rounded-lg cursor-not-allowed" title="Terkunci: Role sedang digunakan oleh User">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                                </span>
                                            @endif
                                        </div>

                                        <div x-show="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto overflow-x-hidden bg-black/50" style="display: none;" x-transition>
                                            <div class="relative w-full max-w-md p-4 max-h-full" @click.outside="showEditModal = false">
                                                <div class="relative bg-white rounded-2xl shadow-xl text-left">
                                                    <div class="flex items-center justify-between p-5 border-b border-gray-100 rounded-t text-gray-800">
                                                        <h3 class="text-lg font-bold">Edit Role</h3>
                                                        <button @click="showEditModal = false" type="button" class="text-gray-400 hover:bg-gray-100 hover:text-gray-900 rounded-lg text-sm w-8 h-8 inline-flex justify-center items-center">
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 14 14"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"></path></svg>
                                                        </button>
                                                    </div>
                                                    <form action="{{ route('roles.update', $role->id) }}" method="POST" class="p-5 space-y-4">
                                                        @csrf
                                                        @method('PUT')
                                                        <div>
                                                            <label class="block mb-2 text-sm font-bold text-gray-700">Nama Role</label>
                                                            <input type="text" name="name" value="{{ $role->name }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-[#018F8F] focus:border-[#018F8F] block w-full p-2.5" required>
                                                        </div>
                                                        <div>
                                                            <label class="block mb-2 text-sm font-bold text-gray-700">Deskripsi</label>
                                                            <textarea name="description" rows="3" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-[#018F8F] focus:border-[#018F8F] block w-full p-2.5">{{ $role->description }}</textarea>
                                                        </div>
                                                        <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                                                            <button @click="showEditModal = false" type="button" class="text-gray-500 bg-white hover:bg-gray-100 rounded-xl border border-gray-200 text-sm font-bold px-5 py-2.5 transition-colors">Batal</button>
                                                            <button type="submit" class="text-white bg-[#018F8F] hover:bg-[#016F6F] font-bold rounded-xl text-sm px-5 py-2.5 transition-colors shadow-md">Simpan Perubahan</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                                        <div class="flex flex-col items-center justify-center">
                                            <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                            <p class="font-medium text-gray-400">Belum ada data Role/Hak Akses.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div x-show="showAddModal" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto overflow-x-hidden bg-black/50" style="display: none;" x-transition>
                <div class="relative w-full max-w-md p-4 max-h-full" @click.outside="showAddModal = false">
                    <div class="relative bg-white rounded-2xl shadow-xl text-left">
                        <div class="flex items-center justify-between p-5 border-b border-gray-100 rounded-t text-gray-800">
                            <h3 class="text-lg font-bold">Tambah Role Baru</h3>
                            <button @click="showAddModal = false" type="button" class="text-gray-400 hover:bg-gray-100 hover:text-gray-900 rounded-lg text-sm w-8 h-8 inline-flex justify-center items-center">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 14 14"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"></path></svg>
                            </button>
                        </div>
                        <form action="{{ route('roles.store') }}" method="POST" class="p-5 space-y-4">
                            @csrf
                            <div>
                                <label class="block mb-2 text-sm font-bold text-gray-700">Nama Role</label>
                                <input type="text" name="name" placeholder="Misal: Training IT" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring focus:ring-[#018F8F]/20 focus:border-[#018F8F] block w-full p-2.5" required>
                            </div>
                            <div>
                                <label class="block mb-2 text-sm font-bold text-gray-700">Deskripsi</label>
                                <textarea name="description" rows="3" placeholder="Jelaskan peran role ini..." class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring focus:ring-[#018F8F]/20 focus:border-[#018F8F] block w-full p-2.5"></textarea>
                            </div>
                            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                                <button @click="showAddModal = false" type="button" class="text-gray-500 bg-white hover:bg-gray-100 rounded-xl border border-gray-200 text-sm font-bold px-5 py-2.5 transition-colors">Batal</button>
                                <button type="submit" class="text-white bg-[#018F8F] hover:bg-[#016F6F] font-bold rounded-xl text-sm px-5 py-2.5 transition-colors shadow-md">Simpan Role</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>