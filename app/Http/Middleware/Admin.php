<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Admin
{
    // Solo deja pasar a usuarios con sesión iniciada y role_id = 2 (admin)
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->role_id == 2) {
            return $next($request);
        }

        return redirect('/')->with('error', 'No tienes permiso para entrar en el panel de administración');
    }
}
