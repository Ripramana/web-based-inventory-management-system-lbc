<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>LITAM - @yield('title', 'Luna IT Asset Management')</title>

        <link rel="icon" type="image/png" href="{{ asset('images/logo_luna_putih.svg') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

    </head>
    <body class="font-sans antialiased bg-[#F8FAFC]"> 
        <div class="flex h-screen overflow-hidden" x-data="{ open: false }">
        
            <aside class="w-72 bg-white shadow-xl z-20 relative flex flex-col flex-shrink-0">
                <div class="p-8 shadow-lg z-10 border-b-2">
                    <div class="w-full p-0 m-0 border border-gray-200 overflow-hidden bg-white shrink-0 rounded-xl shadow-md">
    
                    <img src="{{ asset('images/header_sidebar2.png') }}" 
                        alt="Logo Luna IT" 
                        class="w-full h-auto object-cover block">
                        
                    </div>
                </div>

                <nav class="flex-1 px-4 py-6 overflow-y-auto space-y-6 pb-8 no-scrollbar">
                    
                    <div>
                        <a href="{{ route('dashboard') }}" 
                            class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-gray-100 text-gray-800 font-bold' : 'text-gray-500 hover:bg-gray-100 font-medium' }}">
                            <svg class="w-5 h-5 {{ request()->routeIs('dashboard') ? 'text-gray-800' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                            <span>Dashboard</span>
                        </a>
                    </div>

                    <div>
                        <p class="px-4 text-[11px] font-bold text-gray-400 uppercase tracking-[0.2em] mb-3">Data Master</p>
                        <div class="space-y-1">
                            
                            <div x-data="{ open: {{request()->routeIs('assets.*', 'categories.*', 'units.*') ? 'true' : 'false'}} }">
                                <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 text-gray-500 hover:bg-gray-100 rounded-xl transition-all focus:outline-none
                                {{request()->routeIs('assets.*', 'categories.*', 'units.*') ? 'bg-gray-100 text-[#018F8F]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'}}">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                        <span class="font-medium text-sm text-gray-700">Data Aset</span>
                                    </div>
                                    <svg :class="{'rotate-180': open}" class="w-4 h-4 transition-transform duration-200 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                                
                                <div x-show="open"
                                    x-transition:enter="transition ease-out duration-200"
                                    x-transition:enter-start="opacity-0 -translate-y-2" 
                                    x-transition:enter-end="opacity-100 translate-y-0"
                                    class="pl-12 pr-4 mt-1 space-y-2" style="display: none;">
                                        <a href="{{route('assets.index')}}" class="block py-2 text-sm rounded-xl transition-colors {{request()->routeIs('assets.*') ? 'text-gray-700 font-bold bg-[#018F8F]/10' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'}}">&nbsp; &nbsp; ❖ &nbsp; Aset</a>
                                        <a href="{{route('categories.index')}}" class="block py-2 text-sm rounded-xl transition-colors {{request()->routeIs('categories.*') ? 'text-gray-700 font-bold bg-[#018F8F]/10' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'}}">&nbsp; &nbsp; ❖ &nbsp; Kategori</a>
                                        <a href="{{route('units.index')}}" class="block py-2 text-sm rounded-xl transition-colors {{request()->routeIs('units.*') ? 'text-gray-700 font-bold bg-[#018F8F]/10' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'}}">&nbsp; &nbsp; ❖ &nbsp;  Satuan</a>
                                </div>
                            </div>

                            <a href="{{route('locations.index')}}" class="flex items-center gap-3 px-4 py-3 text-gray-500 rounded-xl transition-colors {{request()->routeIs('locations.*') ? 'bg-gray-100 text-[#018F8F]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'}}">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-gray-400">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                                <span class="font-medium text-sm text-gray-700">Lokasi</span>
                            </a>
                            @if(auth()->user()->role && auth()->user()->role->name === 'Admin')
                                <a href="{{route('suppliers.index')}}" class="flex items-center gap-3 px-4 py-3 text-gray-500 rounded-xl transition-colors {{request()->routeIs('suppliers.*') ? 'bg-gray-100 text-[#018F8F]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'}}">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                    <span class="font-medium text-sm text-gray-700">Supplier</span>
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- 👇 TAMBAHAN BARU: MENU PENGADAAN (PROCUREMENT) -->
                    @if(auth()->user()->role && auth()->user()->role->name === 'Admin')
                    <div>
                        <p class="px-4 text-[11px] font-bold text-gray-400 uppercase tracking-[0.2em] mb-3">Pengadaan</p>
                        <div class="space-y-1">
                            <a href="{{route('procurements.index')}}" class="flex items-center gap-3 px-4 py-3 text-gray-500 rounded-xl transition-colors {{request()->routeIs('procurements.*') ? 'bg-gray-100 text-[#018F8F]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'}}">
                                <!-- Ikon keranjang belanja / troli -->
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                <span class="font-medium text-sm text-gray-700">Logbook Pengadaan</span>
                            </a>
                        </div>
                    </div>
                    @endif
                    <!-- ☝️ AKHIR TAMBAHAN MENU -->

                    <div>
                        <p class="px-4 text-[11px] font-bold text-gray-400 uppercase tracking-[0.2em] mb-3">Mutasi Aset</p>
                        <div class="space-y-1">
                            <a href="{{route('asset_incomings.index')}}" class="flex items-center gap-3 px-4 py-3 text-gray-500 rounded-xl transition-colors {{request()->routeIs('asset_incomings.*') ? 'bg-gray-100 text-[#018F8F]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'}}">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                                <span class="font-medium text-sm text-gray-700">Aset Masuk</span>
                            </a>
                            <a href="{{route('asset_outgoings.index')}}" class="flex items-center gap-3 px-4 py-3 text-gray-500 rounded-xl transition-colors {{request()->routeIs('asset_outgoings.*') ? 'bg-gray-100 text-[#018F8F]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'}}">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                <span class="font-medium text-sm text-gray-700">Aset Keluar</span>
                            </a>
                        </div>
                    </div>

                    @if(auth()->user()->role && auth()->user()->role->name === 'Admin')
                    <div>
                        <p class="px-4 text-[11px] font-bold text-gray-400 uppercase tracking-[0.2em] mb-3">Laporan</p>
                        <div class="space-y-1">

                                <a href="{{route('reports.procurement.index')}}" class="flex items-center gap-3 px-4 py-3 text-gray-500 rounded-xl transition-colors {{request()->routeIs('reports.procurement.index*') ? 'bg-gray-100 text-[#018F8F]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'}}">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    <span class="font-medium text-sm text-gray-700">Laporan Pengadaan</span>
                                </a>
                                <a href="{{route('reports.stock.index')}}" class="flex items-center gap-3 px-4 py-3 text-gray-500 rounded-xl transition-colors {{request()->routeIs('reports.stock.index*') ? 'bg-gray-100 text-[#018F8F]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'}}">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    <span class="font-medium text-sm text-gray-700">Laporan Stok</span>
                                </a>
                                <a href="{{route('reports.incoming.index')}}" class="flex items-center gap-3 px-4 py-3 text-gray-500 rounded-xl transition-colors {{request()->routeIs('reports.incoming.index*') ? 'bg-gray-100 text-[#018F8F]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'}}">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path></svg>
                                    <span class="font-medium text-sm text-gray-700">Laporan Aset Masuk</span>
                                </a>
                                <a href="{{route('reports.outgoing.index')}}" class="flex items-center gap-3 px-4 py-3 text-gray-500 rounded-xl transition-colors {{request()->routeIs('reports.outgoing.index*') ? 'bg-gray-100 text-[#018F8F]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'}}">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                    <span class="font-medium text-sm text-gray-700">Laporan Aset Keluar</span>
                                </a>
                        </div>
                    </div> 
                    @endif
                    
                    @if(auth()->user()->role && auth()->user()->role->name === 'Admin')
                    <div>
                        <p class="px-4 text-[11px] font-bold text-gray-400 uppercase tracking-[0.2em] mb-3">Manajemen Pengguna</p>
                        <div class="space-y-1">
                            
                                <a href="{{route('users.index')}}" class="flex items-center gap-3 px-4 py-3 text-gray-500 rounded-xl transition-colors {{request()->routeIs('users.*') ? 'bg-gray-100 text-[#018F8F]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'}}">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                    <span class="font-medium text-sm text-gray-700">Data Pengguna</span>
                                </a>
                                <a href="{{route('roles.index')}}" class="flex items-center gap-3 px-4 py-3 text-gray-500 rounded-xl transition-colors {{request()->routeIs('roles.*') ? 'bg-gray-100 text-[#018F8F]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'}}">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.963 11.963 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                    <span class="font-medium text-sm text-gray-700">Hak Akses / Role</span>
                                </a>
                                <a href="{{route('histori.index')}}" class="flex items-center gap-3 px-4 py-3 text-gray-500 rounded-xl transition-colors {{request()->routeIs('histori.*') ? 'bg-gray-100 text-[#018F8F]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'}}">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span class="font-medium text-sm text-gray-700">Histori Aset</span>
                                </a>
                        </div>
                    </div>
                    @endif
                </nav>
            </aside>

            <div class="flex-1 flex flex-col overflow-hidden">
                <header class="h-20 bg-white shadow-md z-10 relative flex items-center justify-between px-8 flex-shrink-0">
                    <div class="text-xl font-bold text-gray-800">
                        {{ $header ?? 'Dashboard' }}
                    </div>
                    
                    <div class="hidden sm:flex sm:items-center">
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="flex items-center gap-3 text-sm font-medium text-gray-500 hover:text-gray-700 focus:outline-none transition duration-150 ease-in-out">
                                    <div class="text-right hidden md:block">
                                        <p class="text-sm font-bold text-gray-800">{{ Auth::user()->name }}</p>
                                        <p class="text-[10px] text-[#018F8F] font-bold uppercase tracking-widest">{{ Auth::user()->role->name ?? 'Belum Ada Role' }}</p>
                                    </div>
                                    <div class="h-10 w-10 rounded-full overflow-hidden bg-gray-200 shadow-sm border border-gray-100">
                                        @if(Auth::user()->profile_photo_path)
                                            <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" class="h-full w-full object-cover">
                                        @else
                                            <div class="h-full w-full flex items-center justify-center bg-[#018F8F] text-white font-bold">
                                                {{ substr(Auth::user()->name, 0, 1) }}
                                            </div>
                                        @endif
                                    </div>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('profile.edit')">
                                    {{ __('Profil') }}
                                </x-dropdown-link>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')"
                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                        {{ __('Keluar') }}
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                </header>

                <main class="flex-1 overflow-y-auto p-8 bg-[#F8FAFC]">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            // Alert untuk Success
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    showConfirmButton: false, // Munculin tombol
                    confirmButtonText: 'Oke', // Teks tombol bisa diganti gaya lo
                    confirmButtonColor: '#018F8F', // Warnanya ngikutin tema Luna (Tosca)
                    iconColor: '#018F8F', // Ikon centangnya juga kita bikin Tosca
                    timer: 3000, // Bakal tetep nutup otomatis setelah 3 detik kalau gak diklik
                    customClass: {
                        popup: 'rounded-2xl border border-gray-100 shadow-xl' // Makin estetik
                    }
                });
            @endif

            // Alert untuk Error (Opsional, kalau ada error validasi dll)
            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: '{{ session('error') }}',
                    confirmButtonText: 'Tutup',
                    confirmButtonColor: '#EF4444', // Warna merah khas Tailwind
                    customClass: {
                        popup: 'rounded-2xl border border-gray-100 shadow-xl'
                    }
                });
            @endif


        // Logika SweetAlert untuk Konfirmasi Hapus
        document.addEventListener('DOMContentLoaded', function () {
            // Cari semua form yang punya class 'delete-form'
            const deleteForms = document.querySelectorAll('.delete-form');
            
            deleteForms.forEach(form => {
                form.addEventListener('submit', function (e) {
                    e.preventDefault(); // Tahan form biar gak langsung ke-submit
                    
                    Swal.fire({
                        title: 'Apakah Anda Yakin?',
                        text: "Data yang dihapus tidak dapat dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#EF4444', // Warna Merah untuk tombol Hapus
                        cancelButtonColor: '#9CA3AF', // Warna Abu-abu untuk Batal
                        confirmButtonText: 'Hapus',
                        cancelButtonText: 'Batal',
                        customClass: {
                            popup: 'rounded-2xl border border-gray-100 shadow-xl'
                        }
                    }).then((result) => {
                        // Kalau user klik tombol "Ya, Hapus!"
                        if (result.isConfirmed) {
                            form.submit(); // Baru form-nya dilepas buat ke-submit beneran
                        }
                    });
                });
            });
        });

        // Alert KHUSUS untuk Error Validasi Form
            @if($errors->any())
                Swal.fire({
                    icon: 'warning', // Pakai warning biar gak terlalu nakut-nakutin
                    title: 'Oops! Ada yang terlewat',
                    html: `
                        <ul style="list-style-type: none; padding: 0; margin: 0; color: red; font-size: 14px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    `,
                    confirmButtonText: 'Periksa Lagi',
                    confirmButtonColor: '#018F8F', // Warna tosca Luna
                    customClass: {
                        popup: 'rounded-2xl border border-gray-100 shadow-xl'
                    }
                });
            @endif
        </script>
    </body>
</html>