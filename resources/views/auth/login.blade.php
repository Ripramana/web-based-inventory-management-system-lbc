<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="text-center mb-6">
        <div class="flex justify-center mb-3">
            <a href="/">
                <img src="{{ asset('images/logo_luna_biru.svg') }}" class="w-24 h-auto drop-shadow-sm" alt="Logo Luna Beach Club">
            </a>
        </div>
        <h2 class="text-xl font-extrabold text-[#3b7d7e]">SISTEM INVENTARIS DEPARTEMEN IT</h2>
        <p class="text-sm text-gray-400 mt-1 font-medium">Masuk untuk mengakses dasbor Anda!</p>
        <p class="border-b border-gray-200 mt-3"></p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-4">
            <label for="email" class="block font-bold text-sm text-gray-800 mb-1.5">Nama Pengguna</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <input id="email" class="block w-full pl-11 py-2.5 border-gray-300 focus:border-[#009698] focus:ring-[#009698] rounded-xl shadow-sm text-sm" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="Masukkan email Anda" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mb-4">
            <label for="password" class="block font-bold text-sm text-gray-800 mb-1.5">Kata Sandi</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <input id="password" class="block w-full pl-11 py-2.5 border-gray-300 focus:border-[#009698] focus:ring-[#009698] rounded-xl shadow-sm text-sm" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-2 mb-6">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-gray-600 shadow-sm focus:ring-[#009698]" name="remember">
                <span class="ml-2 text-sm text-gray-500 font-medium">Ingat saya</span>
            </label>

            {{-- @if (Route::has('password.request'))
                <a class="text-sm text-[#009698] hover:text-[#007B7D] font-bold transition-colors" href="{{ route('password.request') }}">
                    Lupa kata sandi?
                </a>
            @endif --}}
        </div>

        <div>
            <button type="submit" class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-md text-sm font-bold text-white bg-[#009698] hover:bg-[#007B7D] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#009698] transition duration-200 ease-in-out transform hover:-translate-y-0.5">
                Masuk
            </button>
        </div>
        
        <div class="mt-6 pt-4 border-t border-gray-200 flex items-start gap-2 text-[11px] text-gray-400 leading-tight">
            <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            <p>Kredensial Anda dienkripsi dan aman. Akses diberikan berdasarkan peran (<i>role</i>) yang ditugaskan oleh Administrator kepada Anda.</p>
        </div>
    </form>
</x-guest-layout>