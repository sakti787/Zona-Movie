<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\History;
use App\Models\Playlist;
use App\Models\Comment;

class MovieController extends Controller {
    private string $apiKey;
    private string $baseUrl;

    public function __construct() {
        $this->apiKey = config('services.tmdb.api_key');
        $this->baseUrl = 'https://api.themoviedb.org/3';
    }

    public function home(Request $request) {
        $query = $request->input('search');
        if ($query) {
            $response = Http::get("{$this->baseUrl}/search/movie", ['api_key' => $this->apiKey, 'query' => $query]);
        } else {
            $response = Http::get("{$this->baseUrl}/movie/popular", ['api_key' => $this->apiKey]);
        }
        $movies = $response->json()['results'];
        return view('home', compact('movies'));
    }

    public function show($id)
    {
        $response = Http::get("{$this->baseUrl}/movie/{$id}", ['api_key' => $this->apiKey, 'append_to_response' => 'videos']);
        $movie = $response->json();
        $inPlaylist = Playlist::where('user_id', auth()->id())->where('movie_id', $id)->exists();
        History::updateOrCreate(
            ['user_id' => auth()->id(), 'movie_id' => $id],
            ['movie_title' => $movie['title'], 'movie_poster_path' => $movie['poster_path'], 'watched_at' => now()]
        );

        // Ambil data komentar dari database
        $comments = Comment::where('movie_id', $id)->with('user')->latest()->get();

        // Kirim variabel $comments ke view
        return view('movies.show', compact('movie', 'inPlaylist', 'comments'));
    }
}