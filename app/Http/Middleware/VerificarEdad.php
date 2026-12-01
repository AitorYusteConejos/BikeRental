<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarEdad
{
    public function handle(Request $request, Closure $next): Response
    {
       if ($request->input('edad') < 18){
        return redirect('/acceso-denegado');
       }

       return $next($request);
    }
}
