<?php

namespace App\Http\Middleware;

use App\Models\Researcher;
use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $email = session('admin_login');

        if (!$email) {
            session(['message_login' => 'Login First']);
            return redirect()->route('login');
        }

        $admin = Researcher::where('email', $email)->where('role', 'admin')->first();

        if (!$admin) {
            $request->session()->flush();
            return redirect()->route('login')->with('error', 'Session expired. Please log in again.');
        }

        return $next($request);
    }
}
