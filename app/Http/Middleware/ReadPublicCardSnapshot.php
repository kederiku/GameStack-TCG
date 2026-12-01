<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

final class ReadPublicCardSnapshot
{
    /** @param Closure(Request): Response $next */
    public function handle(Request $request, Closure $next): Response
    {
        $connection = DB::connection();
        if ($connection->transactionLevel() === 0) {
            return $connection->transaction(function () use ($connection, $request, $next): Response {
                $connection->statement('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ, READ ONLY');

                return $next($request);
            });
        }

        // PostgreSQL cannot raise isolation in an active transaction. Only return the
        // materialized response if every read saw the same set of committed transactions.
        $snapshot = $connection->scalar('SELECT pg_current_snapshot()::text');
        $response = $next($request);
        abort_unless($snapshot === $connection->scalar('SELECT pg_current_snapshot()::text'), 503);

        return $response;
    }
}
