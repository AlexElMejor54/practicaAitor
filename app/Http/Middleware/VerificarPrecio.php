<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerificarPrecio
{
    public function handle(Request $request, Closure $next)
    {
        // Only validate when precio is present in the request (create/update)
        if ($request->has('precio') && $request->input('precio') < 0) {
            return redirect()->back()->with('error', 'El precio no puede ser negativo.');
        }

        return $next($request);
    }
}
