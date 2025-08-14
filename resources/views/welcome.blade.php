<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nonton Film</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-900 text-white">
    <div class="relative min-h-screen w-full flex items-center justify-center text-center bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1574267432553-f4e2e584c241?q=80&w=2070&auto=format&fit=crop');">
        <div class="absolute inset-0 bg-black opacity-60"></div>

        @if (Route::has('login'))
            <div class="absolute top-0 right-0 p-6">
                @auth
                    <a href="{{ url('/home') }}" class="font-semibold text-gray-200 hover:text-white focus:outline-none">Home</a>
                @else
                    <a href="{{ route('login') }}" class="font-semibold text-gray-200 hover:text-white focus:outline-none">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="ml-4 font-semibold text-gray-200 hover:text-white focus:outline-none">Register</a>
                    @endif
                @endauth
            </div>
        @endif

        <div class="relative z-10 px-4">
            <h1 class="text-5xl md:text-6xl font-extrabold text-white leading-tight mb-4">
                Film Tanpa Batas, <br> Kapan Saja, di Mana Saja.
            </h1>
            <p class="text-lg md:text-xl text-gray-300 mb-8">
                Siap untuk menonton? Daftar sekarang untuk memulai.
            </p>
            <a href="{{ route('register') }}" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-8 rounded-full text-lg transition duration-300">
                Daftar Sekarang
            </a>
        </div>
    </div>

    <div class="py-12 md:py-20">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold text-center mb-10">Populer Saat Ini</h2>
            @if (!empty($popularMovies))
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-6">
                    @foreach ($popularMovies as $movie)
                        @if (!empty($movie['poster_path']))
                            <div class="transform hover:scale-105 transition duration-300">
                               <img src="https://image.tmdb.org/t/p/w500/{{ $movie['poster_path'] }}" alt="{{ $movie['title'] }}" class="rounded-lg shadow-lg">
                            </div>
                        @endif
                    @endforeach
                </div>
            @else
                <p class="text-center text-gray-400">Gagal memuat film populer. Periksa koneksi atau API key Anda.</p>
            @endif
        </div>
    </div>
</body>
</html>