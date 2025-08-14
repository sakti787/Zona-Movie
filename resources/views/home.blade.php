<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <div class="mb-8">
            <form action="{{ route('home') }}" method="GET">
                <input type="text" name="search" placeholder="Cari film..." class="w-full bg-gray-800 border-2 border-gray-700 rounded-full py-3 px-6 text-white focus:outline-none focus:border-red-500 transition">
            </form>
        </div>
        <h2 class="text-2xl font-bold mb-6 text-white">Film Populer</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
            @forelse ($movies as $movie)
                @if ($movie['poster_path'])
                    <a href="{{ route('movie.show', $movie['id']) }}" class="group relative">
                        <img src="https://image.tmdb.org/t/p/w500/{{ $movie['poster_path'] }}" alt="{{ $movie['title'] }}" class="rounded-lg shadow-lg transform hover:scale-105 transition duration-300">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-60 flex items-center justify-center transition duration-300 rounded-lg">
                           <p class="text-white text-center px-2 opacity-0 group-hover:opacity-100">{{ $movie['title'] }}</p>
                        </div>
                    </a>
                @endif
            @empty
                <p class="text-white col-span-full">Tidak ada film yang ditemukan.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>