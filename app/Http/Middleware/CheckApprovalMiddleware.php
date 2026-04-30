<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckApprovalMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            if (auth()->user()->status === 'pending') {
                auth()->logout();
                return redirect('/login')->with('error', 'Akun Anda sedang dalam proses reset password. Tunggu persetujuan admin.');
            }
        }

        return $next($request);
    }
}
