<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            if (str_ends_with(auth()->user()->email, '@telkomsel.ac.id')) {
                return $next($request);
            } else {
                auth()->logout();
                return redirect('/login')->with('error', 'Akses ditolak. Admin harus menggunakan domain @telkomsel.ac.id.');
            }
        }

        return redirect('/home')->with('error', 'Hanya admin yang dapat mengakses halaman ini.');
    }
}
