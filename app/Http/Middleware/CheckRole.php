<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        if (!Auth::check()) {
            return redirect('/buku');
        }
        $allowedRoles = explode('|', $roles); 
        
        if (!in_array(Auth::user()->role, $allowedRoles)) {
            abort(403, 'Akses Ditolak. Anda tidak memiliki izin.');
        }

        return $next($request);
    }
}