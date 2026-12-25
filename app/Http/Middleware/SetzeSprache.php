<?php

namespace App\Http\Middleware;

use App\Support\Sprache;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

/**
 * Stellt die Sprache des UCPs ein: eingeloggt die Sprache des Accounts (users.language), sonst die auf der Loginseite gewaehlte.
 * Deutsch ist Standard. Texte ohne englische Uebersetzung (lang/en.json) erscheinen weiter auf Deutsch.
 */
class SetzeSprache
{
    public function handle(Request $request, Closure $next)
    {
        $sprache = null;
        if (Auth::check()) {
            $sprache = Auth::user()->language ?? null;
        }
        if (! Sprache::gueltig($sprache)) {
            $sprache = session('nw_sprache');
        }
        if (! Sprache::gueltig($sprache)) {
            $sprache = Sprache::STANDARD;
        }
        App::setLocale($sprache);

        $response = $next($request);
        if ($request->cookies->get(Sprache::COOKIE) !== $sprache && method_exists($response, 'withCookie')) {
            $response->withCookie(cookie()->forever(Sprache::COOKIE, $sprache, httpOnly: true));
        }

        return $response;
    }
}
