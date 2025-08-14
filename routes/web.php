<?php
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\SubscriptionFlowController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;



Route::get('/', function () {
    // Ambil API key dari config
    $apiKey = config('services.tmdb.api_key');

    // Panggil API TMDB untuk film populer
    $response = Http::get('https://api.themoviedb.org/3/movie/popular', [
        'api_key' => $apiKey,
        'language' => 'id-ID', // Optional: untuk data bahasa Indonesia
    ]);

    // Ambil hanya 6 film pertama untuk ditampilkan
    $popularMovies = array_slice($response->json()['results'], 0, 6);

    // Kirim data film ke view welcome
    return view('welcome', [
        'popularMovies' => $popularMovies
    ]);
});


Route::middleware('auth')->group(function () {
    // Alur langganan palsu
    Route::get('/packages', [SubscriptionFlowController::class, 'showPackages'])->name('subscription.packages');
    Route::get('/payment', [SubscriptionFlowController::class, 'showPayment'])->name('subscription.payment');
    Route::get('/activate', [SubscriptionFlowController::class, 'activate'])->name('subscription.activate');
    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Fitur utama yang dilindungi
    Route::middleware('fake_subscribed')->group(function () {
        Route::get('/home', [MovieController::class, 'home'])->name('home');
        Route::get('/movie/{id}', [MovieController::class, 'show'])->name('movie.show');
        Route::get('/playlist', [PlaylistController::class, 'index'])->name('playlist.index');
        Route::post('/playlist', [PlaylistController::class, 'store'])->name('playlist.store');
        Route::delete('/playlist/{id}', [PlaylistController::class, 'destroy'])->name('playlist.destroy');
        Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
        Route::delete('/history', [HistoryController::class, 'clear'])->name('history.clear');
        Route::post('/comments', [CommentController::class, 'store'])->name('comments.store');

    });
});

require __DIR__.'/auth.php';