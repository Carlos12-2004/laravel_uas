<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $level
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $level): Response
    {
        if (FacadesAuth::check() && auth()->user()->level) {
        return $next($request);
        }
        return redirect('/user/dashboard')->with('error', 'Kamu tidak memiliki akses ke halaman ini');

        if (FacadesAuth::check() && auth()->user()->level) {
        return $next($request);
        }
        return redirect('/admin/dashboard')->with('error', 'Kamu tidak memiliki akses ke halaman ini');

        if (FacadesAuth::check() && auth()->user()->level) {
        return $next($request);
        }
        return redirect('/superadmin/dashboard')->with('error', 'Kamu tidak memiliki akses ke halaman ini');
    }
}
