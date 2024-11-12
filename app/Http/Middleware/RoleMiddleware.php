<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        $user = Auth::user();

        if ($user->rol_id == $role) {
            return $next($request);
        }

        // Redirección según el rol
        if ($user->rol_id == '1') {
            return redirect()->route('home');
        } elseif ($user->rol_id == '2') {
            return redirect()->route('home_c');
        }

        return redirect()->route('login');
    }
}
