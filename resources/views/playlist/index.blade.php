<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <h2 class="text-2xl font-bold mb-6 text-white">Playlist Saya</h2>
        
        @if($playlists->isNotEmpty())
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
                @foreach ($playlists as $item)
                    <div class="relative group">
                        <a href="{{ route('movie.show', $item->movie_id) }}">
                            <img src="https://image.tmdb.org/t/p/w500/{{ $item->movie_poster_path }}" alt="{{ $item->movie_title }}" class="rounded-lg shadow-lg transform hover:scale-105 transition duration-300">
                        </a>
                        {{-- Tombol Hapus --}}
                        <form action="{{ route('playlist.destroy', $item->id) }}" method="POST" class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white rounded-full p-2 h-8 w-8 flex items-center justify-center leading-none" aria-label="Hapus dari playlist">
                                &times;
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-16">
                <p class="text-gray-400 text-lg">Playlist Anda kosong.</p>
                <p class="text-gray-500 mt-2">Tambahkan film favorit Anda untuk melihatnya di sini.</p>
                <a href="{{ route('home') }}" class="mt-6 inline-block bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-full">
                    Cari Film
                </a>
            </div>
        @endif
    </div>
</x-app-layout>