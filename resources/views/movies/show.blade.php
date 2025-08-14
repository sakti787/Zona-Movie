<x-app-layout>
    {{-- Bagian Detail Film dengan Latar Belakang --}}
    <div style="background-image: url('https://image.tmdb.org/t/p/original/{{ $movie['backdrop_path'] ?? '' }}'); background-size: cover; background-position: center center;">
        <div class="bg-black bg-opacity-70">
            <div class="container mx-auto px-4 py-16 text-white">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="md:col-span-1">
                        <img src="https://image.tmdb.org/t/p/w500/{{ $movie['poster_path'] }}" alt="{{ $movie['title'] }}" class="rounded-lg">
                    </div>
                    <div class="md:col-span-2">
                        <h1 class="text-4xl font-bold mb-2">{{ $movie['title'] }} ({{ !empty($movie['release_date']) ? \Carbon\Carbon::parse($movie['release_date'])->format('Y') : 'N/A' }})</h1>
                        <div class="flex items-center text-gray-400 mb-4">
                            <span>⭐ {{ number_format($movie['vote_average'], 1) }}</span> <span class="mx-2">|</span>
                            <span>{{ !empty($movie['release_date']) ? \Carbon\Carbon::parse($movie['release_date'])->format('M d, Y') : 'Tanggal tidak tersedia' }}</span>
                        </div>
                        <p class="text-gray-300 mb-8">{{ $movie['overview'] }}</p>
                        <div class="flex space-x-4">
                            <a href="#" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-full"> ▶️ Tonton Sekarang </a>
                            @if($inPlaylist)
                                <p class="bg-gray-700 text-white font-bold py-3 px-6 rounded-full">✓ Ada di Playlist</p>
                            @else
                                <form action="{{ route('playlist.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="movie_id" value="{{ $movie['id'] }}">
                                    <input type="hidden" name="movie_title" value="{{ $movie['title'] }}">
                                    <input type="hidden" name="movie_poster_path" value="{{ $movie['poster_path'] }}">
                                    <button type="submit" class="bg-gray-700 hover:bg-gray-600 text-white font-bold py-3 px-6 rounded-full"> + Tambah ke Playlist </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Seksi Komentar --}}
    <div class="container mx-auto px-4 py-8">
        <h2 class="text-2xl font-bold text-white mb-4">Komentar</h2>

        <!-- Form untuk Menambah Komentar Baru -->
        <div class="bg-gray-800 p-6 rounded-lg mb-8">
            <form action="{{ route('comments.store') }}" method="POST">
                @csrf
                <input type="hidden" name="movie_id" value="{{ $movie['id'] }}">
                <textarea name="body" rows="4" class="w-full bg-gray-700 text-white rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-red-500" placeholder="Tulis komentar Anda..." required></textarea>
                <button type="submit" class="mt-3 bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-full">
                    Kirim Komentar
                </button>
            </form>
        </div>

        <!-- Daftar Komentar yang Sudah Ada -->
        <div class="space-y-6">
            @forelse ($comments as $comment)
                <div class="bg-gray-800 p-4 rounded-lg flex items-start space-x-4">
                    {{-- Avatar Inisial Nama --}}
                    <div class="w-10 h-10 bg-gray-600 rounded-full flex-shrink-0 flex items-center justify-center font-bold text-white">
                        {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="flex items-center space-x-2">
                            <h3 class="font-bold text-white">{{ $comment->user->name }}</h3>
                            <p class="text-xs text-gray-400">{{ $comment->created_at->diffForHumans() }}</p>
                        </div>
                        <p class="text-gray-300 mt-1">{{ $comment->body }}</p>
                    </div>
                </div>
            @empty
                <div class="bg-gray-800 p-4 rounded-lg text-center">
                    <p class="text-gray-400">Jadilah yang pertama berkomentar!</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>