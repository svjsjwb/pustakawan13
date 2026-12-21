<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class MemberOnlyMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $role = Auth::user()->role;

        if ($role !== 'member') {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Fitur ini hanya tersedia untuk Member.',
                ], 403);
            }

            return redirect()->route('user.dashboard')
                ->with('error', 'Akun Guest belum memiliki izin melakukan transaksi.');
        }

        return $next($request);
    }
}
