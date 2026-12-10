<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class PerformanceDiagnostics
{
    public function handle(Request $request, Closure $next): Response
    {
        $path = $request->path();

        $targets = [
            'user/catalog',
            'borrowings',
        ];

        if (!in_array($path, $targets, true) || !$request->isMethod('GET')) {
            return $next($request);
        }

        DB::flushQueryLog();
        DB::enableQueryLog();

        $start = hrtime(true);
        $response = null;
        $error = null;

        try {
            $response = $next($request);
            return $response;
        } catch (Throwable $e) {
            $error = get_class($e);
            throw $e;
        } finally {
            $totalMs = (hrtime(true) - $start) / 1e6;
            $queries = DB::getQueryLog();

            $queryTimes = array_column($queries, 'time');
            $slowQueries = collect($queries)
                ->sortByDesc('time')
                ->take(10)
                ->map(function ($query) {
                    return [
                        'time_ms' => $query['time'],
                        'sql' => $query['query'],
                    ];
                })
                ->values()
                ->all();
            $sqlTotalMs = array_sum($queryTimes);

            Log::info('PERFORMANCE_DIAGNOSTIC', [
                'path' => $path,
                'status' => $response?->getStatusCode(),
                'error' => $error,
                'total_ms' => round($totalMs, 2),
                'query_count' => count($queries),
                'sql_total_ms' => round($sqlTotalMs, 2),
                'slowest_query_ms' => round(
                    count($queryTimes) ? max($queryTimes) : 0,
                    2
                ),
                'slow_queries' => $slowQueries,
                'timestamp' => now()->toDateTimeString(),
            ]);

            DB::disableQueryLog();
            DB::flushQueryLog();
        }
    }
}
