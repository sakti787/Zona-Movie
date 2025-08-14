<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class SubscriptionFlowController extends Controller {
    public function showPackages() { return view('subscription.packages'); }
    public function showPayment() { return view('subscription.payment'); }
    public function activate() {
    $user = auth()->user();
    $user->has_completed_flow = true;
    $user->save();

    return redirect()->route('home')->with('success', 'Selamat! Akun Anda telah aktif.');
}
}