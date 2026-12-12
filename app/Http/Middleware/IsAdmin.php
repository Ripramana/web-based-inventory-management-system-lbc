<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan user sudah longin dan punya role
        if (auth()->check() && auth()->user()->role){

            if (auth()->user()->role->name === 'Admin'){
                return $next($request); 
            }
        }

        return redirect()->route('dashboard')->with('error', 'Akses Ditolak! Halaman tersebut khusus untuk Administrator.');
    }
}
