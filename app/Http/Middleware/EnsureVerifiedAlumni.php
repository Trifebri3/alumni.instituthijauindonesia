<?php

namespace App\Http\Middleware;

use App\Services\AlumniNetworkService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class EnsureVerifiedAlumni
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!AlumniNetworkService::isVerifiedAlumniFromSession()) {
            $user = Session::get('user', []);
            return response()->view('auth.not-alumni', [
                'user' => $user,
                'masterWebUrl' => config('services.master.web_url', 'https://program.instituthijauindonesia.or.id'),
            ], 403);
        }

        return $next($request);
    }
}
