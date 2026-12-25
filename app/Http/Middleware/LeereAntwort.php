<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/** Viele Aktionen geben bei fehlender Berechtigung einfach nichts zurueck - statt einer weissen Seite geht es dann zur Startseite. */
class LeereAntwort
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        if ($response instanceof Response && $response->getStatusCode() === 200 && $response->getContent() === '') {
            return redirect('/home')->with('error', __('Ungültige Interaktion!'));
        }

        return $response;
    }
}
