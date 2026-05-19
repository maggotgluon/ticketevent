<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LiffContextMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // If already logged in, skip
        if (Auth::check()) {
            return $next($request);
        }

        // Logic to authenticate user if LINE ID is provided in session or request
        // In a real LIFF app, the frontend sends the user info or token
        // Here we handle the post-redirect or session persistence
        
        return $next($request);
    }
}
