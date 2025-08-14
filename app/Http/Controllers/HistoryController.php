<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class HistoryController extends Controller {
    public function index() {
        $histories = auth()->user()->histories()->latest('updated_at')->distinct('movie_id')->limit(50)->get();
        return view('history.index', compact('histories'));
    }
    public function clear() {
        auth()->user()->histories()->delete();
        return back()->with('success', 'Riwayat berhasil dibersihkan.');
    }
}