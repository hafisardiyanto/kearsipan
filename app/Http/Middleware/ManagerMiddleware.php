<?php

// app/Http/Middleware/ManagerMiddleware.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManagerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::user()->role !== 'manager') {
            return redirect('/'); // Jika bukan Manager, redirect ke halaman utama
        }

        return $next($request);
    }
}
