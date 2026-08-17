<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        $userRole = $request->user()->role;

        // Admin dibebaskan mengakses halaman user, tapi user biasa dilarang mengakses halaman admin
        if ($role === 'admin' && $userRole !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
