<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-white">Riwayat Tontonan</h2>
            <form action="{{ route('history.clear') }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded">Bersihkan Riwayat</button>
            </form>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
            @forelse ($histories as $item)
                <a href="{{ route('movie.show', $item->movie_id) }}">
                    <img src="https://image.tmdb.org/t/p/w500/{{ $item->movie_poster_path }}" alt="{{ $item->movie_title }}" class="rounded-lg shadow-lg">
                </a>
            @empty
                <p class="col-span-full text-white">Riwayat tontonan Anda kosong.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>