<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckFakeSubscription {
    public function handle(Request $request, Closure $next): Response {
        if (auth()->user()->has_completed_flow) {
            return $next($request);
        }
        return redirect()->route('subscription.packages');
    }
}