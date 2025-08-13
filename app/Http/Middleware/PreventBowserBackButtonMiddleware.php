<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventBowserBackButtonMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */

    // This middleware checks if the user has an authentication cookie, and if so, it prevents the browser from caching pages so that after logout, pressing the back button won’t show old authenticated content.
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        // it Looks for a cookie named auth_user. If it exists, it means the user is logged in.
        if ($request->cookie('auth_user')) {
            // setting no-cache headers. These headers prevent browsers from caching pages that prevent users from pressing the back button to see protected pages after logging out
            $response->headers->add([
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma'        => 'no-cache',
                'Expires'       => '0',
            ]);
        }
        // sends the response (with the new cache-control headers, if user was authenticated) back to the browser.
        return $response;
    }
}
