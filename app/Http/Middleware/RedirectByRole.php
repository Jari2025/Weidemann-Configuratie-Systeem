<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectByRole
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->isAdmin() && !$request->is('admin*')) {
            return redirect('/admin');
        }

        if (!$user->isAdmin() && $request->is('admin*')) {
            return redirect('/configurator');
        }

        return $next($request);
    }
}