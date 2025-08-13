<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthCookieMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    // This middleware protects routes so that only users who have an auth_user cookie (meaning they are logged in) can access them
    // If the cookie is missing, the user is redirected to the login page with an error message.
    public function handle(Request $request, Closure $next): Response
    {
        // if user is not logged in/ coookie named 'auth-user' is not exist
        if (! $request->cookie('auth_user')) {
            // Redirect the user to the route named login with attaching an error flash message
            return redirect()->route('login')->with('error', 'You must login first.');
        }

        return $next($request);
    }
}
