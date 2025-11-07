<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerificarPrecio
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->precio < 0) {
            return back()->with('error', 'El precio no puede ser negativo.');
        }

        return $next($request);
    }
}
