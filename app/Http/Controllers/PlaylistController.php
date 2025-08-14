<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Playlist;

class PlaylistController extends Controller {
    public function index() {
        $playlists = auth()->user()->playlists()->latest()->get();
        return view('playlist.index', compact('playlists'));
    }
    public function store(Request $request) {
        $request->validate(['movie_id' => 'required|integer', 'movie_title' => 'required|string', 'movie_poster_path' => 'nullable|string']);
        if (Playlist::where('user_id', auth()->id())->where('movie_id', $request->movie_id)->exists()) {
            return back()->with('info', 'Film sudah ada di playlist.');
        }
        auth()->user()->playlists()->create($request->all());
        return back()->with('success', 'Film ditambahkan ke playlist.');
    }
    public function destroy($id) {
        Playlist::where('user_id', auth()->id())->where('id', $id)->delete();
        return back()->with('success', 'Film dihapus dari playlist.');
    }
}