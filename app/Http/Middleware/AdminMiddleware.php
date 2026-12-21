<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $role = Auth::user()->role;

        if ($role !== 'admin') {
            if (
                $request->expectsJson() ||
                !in_array($request->method(), ['GET', 'HEAD'], true)
            ) {
                return response()->json([
                    'message' => 'Forbidden.',
                ], 403);
            }

            $destination = match ($request->path()) {
                'catalog' => 'user.catalog',
                'borrowings' => 'user.loans',
                'reservations' => 'user.reservations',
                'dashboard' => 'user.dashboard',
                default => 'user.dashboard',
            };

            return redirect()->route($destination);
        }

        $response = $next($request);

        $response->headers->set(
            'Cache-Control',
            'private, no-store, no-cache, must-revalidate, max-age=0'
        );
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');

        return $response;
    }
}
