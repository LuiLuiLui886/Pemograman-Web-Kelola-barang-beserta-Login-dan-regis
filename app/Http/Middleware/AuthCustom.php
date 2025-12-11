<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthCustom
{
    public function handle(Request $request, Closure $next)
    {
        // Cek menggunakan Auth bawaan Laravel
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}
