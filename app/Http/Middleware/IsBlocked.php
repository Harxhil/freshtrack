<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsBlocked
{
    public function handle($request, Closure $next)
    {
        if (auth()->check() && auth()->user()->is_blocked) {
            auth()->logout();

            return redirect('/login')->withErrors([
                'email' => 'Your account has been blocked by admin.'
            ]);
        }

        return $next($request);
    }
}
