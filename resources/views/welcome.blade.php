<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beranda - Sistem Inventaris Luna Beach Club</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-sans">
    <div class="relative min-h-screen bg-cover bg-center" style="background-image: url('{{ asset('images/luna_welcome.webp') }}'); background-attachment: fixed;">
        
        <div class="absolute inset-0 bg-black/60 backdrop-blur-[2px]"></div>

        <div id="particles-js" class="absolute inset-0 z-0 pointer-events-none"></div>

        <div class="relative z-10 z-index:10 flex flex-col items-center justify-center min-h-screen text-center text-white px-6">
            
            <div class="mb-6">
                <img src="{{ asset('images/logo_luna_putih.svg') }}" alt="Logo Luna Beach Club" class="w-28 md:w-40 h-auto mx-auto drop-shadow-xl">
            </div>

            <h1 class="text-4xl md:text-6xl font-extrabold mb-4 drop-shadow-xl tracking-tight leading-tight">
                Sistem Informasi Manajemen <br class="hidden md:block">Inventaris Aset Departemen IT
            </h1>
            
            <p class="text-xl md:text-2xl mb-4 drop-shadow-md font-semibold text-teal-300 tracking-wide uppercase">
                Luna Beach Club Bali
            </p>

            <p class="max-w-2xl text-base md:text-lg mb-10 drop-shadow-md font-light text-gray-200 leading-relaxed">
                Sebuah sistem informasi berbasis <i> website </i> untuk mendata, memantau kondisi, serta mengelola seluruh aset teknologi informasi secara efisien dan akurat demi mendukung kelancaran operasional Departemen IT Luna Beach Club Bali.
            </p>
            
            @if (Route::has('login'))
                <div class="flex flex-col sm:flex-row gap-4 mt-2">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="inline-flex justify-center items-center px-8 py-3 bg-teal-600 hover:bg-teal-500 text-white rounded-lg font-bold transition-all ease-in-out duration-300 shadow-[0_0_15px_rgba(13,148,136,0.6)] transform hover:-translate-y-1">
                            Buka Dasbor Utama
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex justify-center items-center px-8 py-3 bg-teal-600 hover:bg-teal-500 text-white rounded-lg font-bold transition-all ease-in-out duration-300 shadow-[0_0_15px_rgba(13,148,136,0.6)] transform hover:-translate-y-1">
                            Masuk ke Sistem
                        </a>
                        
                        {{-- <a href="#tentang" class="inline-flex justify-center items-center px-8 py-3 bg-transparent border-2 border-white/70 hover:bg-white hover:text-black text-white rounded-lg font-bold transition-all ease-in-out duration-300 transform hover:-translate-y-1">
                            Informasi Sistem
                        </a> --}}
                    @endauth
                </div>
            @endif

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>

    <script>
        particlesJS("particles-js", {
            "particles": {
                "number": {
                    "value": 60, // Jumlah partikel debunya
                    "density": { "enable": true, "value_area": 800 }
                },
                "color": { "value": "#ffffff" }, // Warna putih
                "shape": { "type": "circle" },
                "opacity": {
                    "value": 0.4, // Agak transparan
                    "random": true, // Transparansinya beda-beda tiap debu
                    "anim": { "enable": true, "speed": 1, "opacity_min": 0.1, "sync": false } // Efek kelap-kelip pelan
                },
                "size": {
                    "value": 3, // Ukuran debu
                    "random": true,
                    "anim": { "enable": true, "speed": 2, "size_min": 0.1, "sync": false }
                },
                "line_linked": {
                    "enable": false // DIMATIKAN biar ga ada garis-garis jaring (murni debu)
                },
                "move": {
                    "enable": true,
                    "speed": 0.8, // Geraknya super pelan biar estetik
                    "direction": "top", // Melayang ke atas
                    "random": true,
                    "straight": false,
                    "out_mode": "out",
                    "bounce": false
                }
            },
            "interactivity": {
                "detect_on": "canvas",
                "events": {
                    "onhover": { "enable": false }, // Dimatiin biar ga lebay pas kena mouse
                    "onclick": { "enable": false },
                    "resize": true
                }
            },
            "retina_detect": true
        });
    </script>
</body>
</html>