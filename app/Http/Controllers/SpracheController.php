<?php

namespace App\Http\Controllers;

use App\Support\Sprache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SpracheController extends Controller
{
    /** Auswahl auf der Loginseite (Link) und in den Einstellungen (Formular). */
    public function wechseln(Request $request, ?string $sprache = null)
    {
        $sprache = $sprache ?? $request->input('sprache');
        if (! Sprache::gueltig($sprache)) {
            return redirect()->back()->with('error', __('Ungültige Interaktion!'));
        }

        if (Auth::check()) {
            // Der Gameserver speichert die Sprache beim Ausloggen mit, eine Aenderung waehrend man online ist ginge verloren.
            if (Auth::user()->online == 1) {
                return redirect()->back()->with('error', __('Du bist nicht offline!'));
            }
            Sprache::speichern(Auth::user()->id, $sprache);
        }
        session(['nw_sprache' => $sprache]);
        app()->setLocale($sprache);

        return Auth::check()
            ? redirect()->back()->with('success', __('Sprache erfolgreich geändert!'))
            : redirect()->back();
    }
}
