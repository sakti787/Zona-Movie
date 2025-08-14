<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MovieApiController extends Controller
{
    /**
     * Mengambil daftar film populer dan hanya menampilkan data gambar.
     */
    public function popularImages()
    {
        // Ambil API Key dari file .env
        $apiKey = config('services.tmdb.api_key', env('TMDB_API_KEY'));

        // Panggil API TMDB untuk film populer
        $response = Http::get('https://api.themoviedb.org/3/movie/popular', [
            'api_key' => $apiKey
        ]);

        // Ambil hanya bagian 'results' dari respons
        $movies = $response->json()['results'];

        // Proses data untuk menyusun ulang output
        $formattedMovies = collect($movies)->map(function ($movie) {
            // Pastikan film memiliki poster
            if (empty($movie['poster_path'])) {
                return null; // Lewati film tanpa poster
            }

            // Kembalikan hanya data yang kita inginkan
            return [
                'id' => $movie['id'],
                'title' => $movie['title'],
                'poster_url' => 'https://image.tmdb.org/t/p/w500' . $movie['poster_path']
            ];
        })->filter(); // Hapus nilai null dari koleksi

        // Kembalikan sebagai respons JSON
        return response()->json([
            'status' => 'success',
            'data' => $formattedMovies
        ]);
    }
}