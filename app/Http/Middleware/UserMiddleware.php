<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $role = Auth::user()->role;

        // Area User hanya untuk Member dan Guest.
        if (!in_array($role, ['member', 'guest'], true)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Anda tidak memiliki akses ke area pengguna.',
                ], 403);
            }

            if ($role === 'admin') {
                return redirect()->route('dashboard')
                    ->with('error', 'Admin tidak dapat mengakses area Member.');
            }

            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}
