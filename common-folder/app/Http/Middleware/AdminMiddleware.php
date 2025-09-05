<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle(Request $request, Closure $next): Response
{
    if (!auth()->check()) {
        return redirect('/'); // Not logged in, redirect
    }

    $user = auth()->user();

    // Allow if admin or hospital (role == 2)
    if ($user->is_admin == 1 || $user->role == 2) {
        return $next($request);
    }

    return redirect('/'); // Otherwise redirect
}

}
