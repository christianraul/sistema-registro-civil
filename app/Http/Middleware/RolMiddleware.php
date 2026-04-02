<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\Usuario;

class RolMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  int  $rolId
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $rol)
    {
        $user = Auth::user();

        if (!$user) {
            abort(403);
        }

        if ($user->rol->nombre !== $rol) {
            abort(403);
        }

        return $next($request);
    }
}
