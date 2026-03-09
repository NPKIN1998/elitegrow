<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Only allow user 'Tessy0078' as admin
        if (!$user || $user->username !== 'Tessy0078') {
            return redirect()->route('dashboard')->with(['toast' => [
                'type' => 'error',
                'title' => 'Access Denied',
                'message' => "You are not authorized to access the admin area.",
            ]]);
        }

        return $next($request);
    }
}
