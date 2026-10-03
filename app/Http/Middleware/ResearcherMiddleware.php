<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ResearcherMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('user_login') && !session('admin_login')) {
            session(['message_login' => 'Login First']);
            return redirect()->route('login');
        }
        return $next($request);
    }
}
