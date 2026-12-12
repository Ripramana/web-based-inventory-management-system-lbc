<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Data Pengguna') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8" x-data="{ showAddModal: false }">

            <div class="bg-white p-4 rounded-2xl shadow-md mb-6 flex flex-col md:flex-row justify-between items-center gap-4 border border-gray-100">
                    
                <div class="mb-2 max-w-md">
                    <h3 class="text-lg font-bold text-gray-800">Daftar Pengguna Sistem</h3>
                    <p class="text-sm text-gray-500">Kelola akun staf, hak akses role, beserta status aktif pengguna.</p>
                    <form action="{{ route('users.index') }}" method="GET" class="flex gap-2 pt-3">
                        <div class="relative flex-1 w-full">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email pengguna..." class="bg-white border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-[#018F8F]/20 focus:border-[#018F8F] block w-full pl-10 p-2.5 shadow-sm">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                        </div>
                        <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white font-medium rounded-xl text-sm px-5 py-2.5 shadow-sm transition-all">
                            Cari 
                        </button>
                        @if(request('search'))
                            <a href="{{ route('users.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-600 font-medium rounded-xl text-sm px-4 py-2.5 shadow-sm transition-all flex items-center justify-center">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>
                <button @click="showAddModal = true" class="bg-[#018F8F] hover:bg-[#016F6F] text-white font-bold py-2.5 px-6 rounded-xl shadow-md transition-all flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m4.5-5.5a3 3 0 11-6 0 3 3 0 016 0zM12 13a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Tambah Pengguna
                </button>
            </div>
            

            <div class="bg-white overflow-hidden shadow-md rounded-2xl border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead class="bg-gray-100 text-gray-800 uppercase tracking-wider font-bold text-xs border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 w-16 text-center">No</th>
                                <th class="px-6 py-4">Nama & Email</th>
                                <th class="px-6 py-4">No. Telepon</th>
                                <th class="px-6 py-4">Hak Akses / Role</th>
                                <th class="px-6 py-4 text-center">Status</th>
                                <th class="px-6 py-4 w-32 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($users as $user)
                                <tr class="hover:bg-gray-50 transition-colors" x-data="{ showEditModal: false }">
                                    <td class="px-6 py-4 font-mono font-bold text-gray-600 text-center">
                                        {{ $users->firstItem() + $loop->index }}.
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-gray-800">{{ $user->name }}</div>
                                        <div class="text-xs text-gray-400 font-mono">{{ $user->email }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-500 font-mono text-xs">
                                        {{ $user->telephone ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center justify-center px-3 py-0.5 rounded-full bg-[#018F8F]/10 text-[#018F8F] font-bold text-xs tracking-wide">
                                            {{ $user->role->name ?? 'Belum Set Role' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($user->status == 'aktif')
                                            <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-md text-xs font-bold bg-green-100 text-green-700 capitalize">
                                                🟢 {{ $user->status }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-md text-xs font-bold bg-red-100 text-red-700 capitalize">
                                                🔴 {{ $user->status }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center gap-3">
                                            <button @click="showEditModal = true" class="text-gray-400 hover:text-blue-700 hover:bg-blue-100 transition-colors bg-gray-50 p-2 rounded-lg" title="Edit Pengguna">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </button>

                                            @if($user->id !== auth()->id())
                                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-gray-500 hover:text-red-700 hover:bg-red-100 transition-colors bg-gray-50 p-2 rounded-lg" title="Hapus Pengguna">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-gray-300 bg-gray-50 p-2 rounded-lg cursor-not-allowed" title="Terkunci: Anda tidak bisa menghapus akun sendiri yang sedang aktif">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                                </span>
                                            @endif
                                        </div>

                                        <div x-show="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto overflow-x-hidden bg-black/50" style="display: none;" x-transition>
                                            <div class="relative w-full max-w-md p-4 max-h-full" @click.outside="showEditModal = false">
                                                <div class="relative bg-white rounded-2xl shadow-xl text-left">
                                                    <div class="flex items-center justify-between p-5 border-b border-gray-100 rounded-t text-gray-800">
                                                        <h3 class="text-lg font-bold">Edit Data Pengguna</h3>
                                                        <button @click="showEditModal = false" type="button" class="text-gray-400 hover:bg-gray-100 hover:text-gray-900 rounded-lg text-sm w-8 h-8 inline-flex justify-center items-center">
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 14 14"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"></path></svg>
                                                        </button>
                                                    </div>
                                                    <form action="{{ route('users.update', $user->id) }}" method="POST" class="p-5 space-y-4 max-h-[75vh] overflow-y-auto no-scrollbar">
                                                        @csrf
                                                        @method('PUT')
                                                        <div>
                                                            <label class="block mb-1.5 text-sm font-bold text-gray-700">Nama Lengkap</label>
                                                            <input type="text" name="name" value="{{ $user->name }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-[#018F8F] focus:border-[#018F8F] block w-full p-2.5" required>
                                                        </div>
                                                        <div>
                                                            <label class="block mb-1.5 text-sm font-bold text-gray-700">Email</label>
                                                            <input type="email" name="email" value="{{ $user->email }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-[#018F8F] focus:border-[#018F8F] block w-full p-2.5" required>
                                                        </div>
                                                        <div>
                                                            <label class="block mb-1.5 text-sm font-bold text-gray-700">No. Telepon / WA</label>
                                                            <input type="text" name="telephone" value="{{ $user->telephone }}" required class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-[#018F8F] focus:border-[#018F8F] block w-full p-2.5">
                                                        </div>
                                                        <div>
                                                            <label class="block mb-1.5 text-sm font-bold text-gray-700">Hak Akses / Role *</label>
                                                            <select name="role_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-[#018F8F] focus:border-[#018F8F] block w-full p-2.5" required>
                                                                @foreach($roles as $role)
                                                                    <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div>
                                                            <label class="block mb-1.5 text-sm font-bold text-gray-700">Status Akun</label>
                                                            <select name="status" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-[#018F8F] focus:border-[#018F8F] block w-full p-2.5" required>
                                                                <option value="aktif" {{ $user->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                                                <option value="tidak aktif" {{ $user->status == 'tidak aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                                            </select>
                                                        </div>
                                                        <div class="p-3 bg-yellow-50 border border-yellow-200 rounded-xl">
                                                            <label class="block mb-1.5 text-sm font-bold text-yellow-800">Ubah Password (Opsional)</label>
                                                            <input type="password" name="password" placeholder="Isi hanya jika ingin ganti password..." class="bg-white border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-[#018F8F] focus:border-[#018F8F] block w-full p-2.5">
                                                            <span class="text-[10px] text-gray-400 block mt-1">Biarkan kosong jika tidak ingin merubah password lama staf.</span>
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
                                    <td colspan="6" class="px-6 py-10 text-center text-gray-500">Data Pengguna Kosong.</td>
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
                            <h3 class="text-lg font-bold">Registrasi Pengguna Baru</h3>
                            <button @click="showAddModal = false" type="button" class="text-gray-400 hover:bg-gray-100 hover:text-gray-900 rounded-lg text-sm w-8 h-8 inline-flex justify-center items-center">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 14 14"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"></path></svg>
                            </button>
                        </div>
                        <form action="{{ route('users.store') }}" method="POST" class="p-5 space-y-4 max-h-[75vh] overflow-y-auto no-scrollbar">
                            @csrf
                            <div>
                                <label class="block mb-1.5 text-sm font-bold text-gray-700">Nama Lengkap</label>
                                <input type="text" name="name" placeholder="Misal: I Made Putra" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-[#018F8F] focus:border-[#018F8F] block w-full p-2.5" required>
                            </div>
                            <div>
                                <label class="block mb-1.5 text-sm font-bold text-gray-700">Email</label>
                                <input type="email" name="email" placeholder="staf@lunabeachclubbali.com" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-[#018F8F] focus:border-[#018F8F] block w-full p-2.5" required>
                            </div>
                            <div>
                                <label class="block mb-1.5 text-sm font-bold text-gray-700">No. Telepon / WA</label>
                                <input type="text" name="telephone" placeholder="08123xxxx" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-[#018F8F] focus:border-[#018F8F] block w-full p-2.5">
                            </div>
                            <div>
                                <label class="block mb-1.5 text-sm font-bold text-gray-700">Hak Akses / Role</label>
                                <select name="role_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-[#018F8F] focus:border-[#018F8F] block w-full p-2.5" required>
                                    <option value="" disabled selected>-- Pilih Hak Akses --</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block mb-1.5 text-sm font-bold text-gray-700">Status Akun</label>
                                <select name="status" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-[#018F8F] focus:border-[#018F8F] block w-full p-2.5" required>
                                    <option value="aktif" selected>Aktif</option>
                                    <option value="tidak aktif">Tidak Aktif</option>
                                </select>
                            </div>
                            <div x-data="{ showPw: false }">
                                <label class="block mb-1.5 text-sm font-bold text-gray-700">Password Bawaan</label>
                                <div class="relative">
                                    <input :type="showPw ? 'text' : 'password'" 
                                        name="password" 
                                        placeholder="Minimal 8 Karakter..." 
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-[#018F8F] focus:border-[#018F8F] block w-full p-2.5 pr-10" 
                                        required>
                                    
                                    <button type="button" @click="showPw = !showPw" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                                        <svg x-show="!showPw" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg x-show="showPw" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.025 10.025 0 014.132-5.4M9.695 3.515A10.026 10.026 0 0112 3c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.4M9.9 9.9a3 3 0 114.2 4.2m-4.2-4.2l4.2 4.2M3 3l18 18" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="px-6 py-4 bg-gray-50 flex justify-end gap-3 rounded-b-2xl mt-4 border-t border-gray-100">
                                <button type="button" @click="showAddModal = false" class="px-4 py-2 bg-white border border-gray-300 rounded-xl text-sm font-bold text-gray-700 hover:bg-gray-100 transition-colors">
                                    Batal
                                </button>
                                <button type="submit" class="px-4 py-2 bg-[#018F8F] hover:bg-[#017a7a] text-white rounded-xl text-sm font-bold shadow-md transition-all">
                                    Simpan Pengguna
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>