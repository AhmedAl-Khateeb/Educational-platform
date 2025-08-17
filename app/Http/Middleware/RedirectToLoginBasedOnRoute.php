<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectToLoginBasedOnRoute
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            if (str_contains($request->path(), 'dashboard') || str_contains($request->path(), 'admin')) {
                return redirect()->route('admin.login');
            } else {
                return redirect()->route('login');
            }
        }
        return $next($request);
    }
}
