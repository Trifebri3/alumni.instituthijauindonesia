<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAlumniSession
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('api_token') || !session()->has('user')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk mengakses Portal Alumni.');
        }

        return $next($request);
    }
}
