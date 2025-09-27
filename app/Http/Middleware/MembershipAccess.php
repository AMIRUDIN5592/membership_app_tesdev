<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MembershipAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to access this content.');
        }

        if (!$user->membershipType) {
            return redirect()->route('membership.select')->with('error', 'Please select a membership plan.');
        }

        $route = $request->route();

        // Only check access for individual article/video show pages
        // Index pages are already handled by controllers with proper limits
        if ($route->getName() === 'articles.show') {
            if (!$user->canAccessArticle(1)) {
                return redirect()->route('membership.upgrade')->with('error', 'Your membership plan does not allow access to articles. Please upgrade your membership.');
            }
        }

        if ($route->getName() === 'videos.show') {
            if (!$user->canAccessVideo(1)) {
                return redirect()->route('membership.upgrade')->with('error', 'Your membership plan does not allow access to videos. Please upgrade your membership.');
            }
        }

        return $next($request);
    }
}
