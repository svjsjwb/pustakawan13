<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventBackHistory
{
    /**
     * Handle an incoming request.
     */
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $response = $next($request);

        /*
        |--------------------------------------------------------------------------
        | JANGAN SIMPAN HALAMAN PROTECTED DI BROWSER CACHE
        |--------------------------------------------------------------------------
        */

        if (
            !$request->is('/') &&
            !str_contains(
                $response->headers->get('Cache-Control', ''),
                'public'
            )
        ) {
            $response->headers->set(
                'Cache-Control',
                'private, no-store, no-cache, must-revalidate, max-age=0'
            );

            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', '0');
        }

        return $response;
    }
}
