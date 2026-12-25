<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Hash;
use App\Support\Sprache;

//LoginController zuständig für alle Auth Sachen
class LoginController extends Controller
{
    const Pepper = "(8wgwWoRld136="; //Eigenen Pepper aussuchen (Random String) - muss auch im Servercode geändert werden und das gleiche wie hier sein

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return Redirect::to('/login')->with('success', __('Logout war erfolgreich!'));
    }

    public function login()
    {
        if (session('nemesusworlducp_codetime') && time() > session('nemesusworlducp_codetime')) {
            session()->forget('nemesusworlducp_code');
            session()->forget('nemesusworlducp_codetime');
            session()->forget('nemesusworlducp_codeid');
            session()->forget('nemesusworlducp_codeforumaccount');
        }
        return view('layouts.auth.login');
    }

    public function passwordForget()
    {
        if (session('nemesusworlducp_codetime') && time() > session('nemesusworlducp_codetime')) {
            session()->forget('nemesusworlducp_code');
            session()->forget('nemesusworlducp_codetime');
            session()->forget('nemesusworlducp_codeid');
            session()->forget('nemesusworlducp_codeforumaccount');
        }
        return view('layouts.auth.passwordforget');
    }

    public function resetPassword(Request $request)
    {
        $email = $request->input('email');
        $name = $request->input('name');
        $sperre = 0;
        $code = FunctionsController::generateCode(); // auch ohne passenden Account, damit die Antwort nichts verrät

        if (session('nemesusworlducp_lasttry') && time() > session('nemesusworlducp_lasttry')) {
            session()->forget('nemesusworlducp_failedadminlogin');
            session()->forget('nemesusworlducp_lasttry');
        }

        if (session('nemesusworlducp_failedadminlogin') >= 3) {
            return Redirect::back()->with('error', __('Du bist für diese Funktion temporär gesperrt!'));
        }

        if (session('nemesusworlducp_codetime') && time() > session('nemesusworlducp_codetime')) {
            session()->forget('nemesusworlducp_code');
            session()->forget('nemesusworlducp_codetime');
            session()->forget('nemesusworlducp_codeid');
            session()->forget('nemesusworlducp_codeforumaccount');
        }

        if (!session('nemesusworlducp_code')) {
            if (!empty($request->input('email')) && strlen($request->input('email')) > 5 && strlen($request->input('email')) <= 64 && !empty($request->input('name')) && strlen($request->input('name')) >= 3 && strlen($request->input('name')) <= 35) {
                $forumaccount = DB::table('users')->where('name', $name)->value('forumaccount');
                $id = DB::table('users')->where('name', $name)->value('id');
                if ($forumaccount != -1 && $id > 0) {
                    $client = new \App\Support\Forum();
                    $response = $client->get('status=password&email=' . $email . '&userid=' . $forumaccount);
                    if ((int)$response->getBody()->getContents() == 1) {
                        $nachricht = "Dein Passwort Wiederherstellungscode: " . $code . ", solltest du keine Passwort Wiederherstellungsanfrage gestellt haben so ignoriere diese Konversation oder melde dich bei einem Admin!";
                        $client->get('status=conversation&betreff=Passwort Wiederherstellung&nachricht=' . $nachricht . '&userid=' . $forumaccount);
                    }
                    else
                    {
                        $sperre = 1;
                    }
                }
                if($sperre == 0)
                {
                    $logtext = "Es wurde eine Passwort Vergessens Anfrage für den Account ".$request->input('name')." gestellt!";
                    DB::table('adminlogs')->insert(array('loglabel' => "ucplog", 'text' => $logtext, 'timestamp' => time(), 'ip' => $_SERVER["REMOTE_ADDR"]));
                }
                if($sperre == 1)
                {
                    session(['nemesusworlducp_failedadminlogin' => session('nemesusworlducp_failedadminlogin') + 1]);
                    session(['nemesusworlducp_lasttry' => time() + (60 * 5)]);
                }
                session(['nemesusworlducp_code' => $code]);
                session(['nemesusworlducp_codeid' => $id]);
                session(['nemesusworlducp_codeforumaccount' => $forumaccount]);
                session(['nemesusworlducp_codetime' => time() + (60 * 15)]);
                return Redirect::to('/passwordForget')->with('success', __('Sofern ein Account vorhanden ist, wurde dir im Forum eine Konversation geschickt!'));
            }
        } else {
            if (!empty($request->input('code')) && is_numeric($request->input('code')) && strlen($request->input('code')) == 4) {
                if ($request->input('code') == session('nemesusworlducp_code')) {
                    $newpassword = FunctionsController::generatePassword(8, 2, 2, true);
                    $forumaccount = session('nemesusworlducp_codeforumaccount');
                    $id = session('nemesusworlducp_codeid');
                    $name = DB::table('users')->where('id', $id)->value('name');
                    if (!$name)  return Redirect::back()->with('error', __('Ungültige Interaktion!'));
                    $nachricht = "Dein neues Passwort, für den Gameserver/UCP: " . $newpassword;
                    $client = new \App\Support\Forum();
                    $client->get('status=conversation&betreff=Dein neues Passwort&nachricht=' . $nachricht . '&userid=' . $forumaccount);
                    DB::table('userlog')->insert(array('userid' =>  $id, 'action' => 'Passwort über Passwort Vergessens Funktion neu generiert!', 'timestamp' => time()));
                    $logtext = $name . " hat sich über die Passwort Vergessens Funktion ein neues Passwort generieren lassen!";
                    DB::table('adminlogs')->insert(array('loglabel' => "ucplog", 'text' => $logtext, 'timestamp' => time(), 'ip' => $_SERVER["REMOTE_ADDR"]));
                    DB::table('users')->where('id', $id)->update(['password' => Hash::make($newpassword . LoginController::Pepper)]);
                    session()->forget('nemesusworlducp_code');
                    session()->forget('nemesusworlducp_codetime');
                    session()->forget('nemesusworlducp_codeid');
                    session()->forget('nemesusworlducp_codeforumaccount');
                    return Redirect::to('login')->with('success', __('Dein neues Passwort wurde dir via Konversation zugeschickt!'));
                } else {
                    //Höchstens 3 Versuche je Code, sonst liesse er sich durchprobieren
                    session(['nemesusworlducp_codefails' => session('nemesusworlducp_codefails', 0) + 1]);
                    if (session('nemesusworlducp_codefails') >= 3) {
                        session()->forget(['nemesusworlducp_code', 'nemesusworlducp_codetime', 'nemesusworlducp_codeid', 'nemesusworlducp_codeforumaccount', 'nemesusworlducp_codefails']);
                        session(['nemesusworlducp_failedadminlogin' => 3, 'nemesusworlducp_lasttry' => time() + (60 * 5)]);
                    }
                    session()->flash('error', __('Ungültiger Code!'));
                    return Redirect::back();
                }
            }
        }
        return Redirect::back()->with('error', __('Ungültige Interaktion'));
    }

    public function postLogin(Request $request)
    {
        $name = $request->input('name');
        $password = $request->input('password');

        if (session('nemesusworlducp_lasttry') && time() > session('nemesusworlducp_lasttry')) {
            session()->forget('nemesusworlducp_failedadminlogin');
            session()->forget('nemesusworlducp_lasttry');
        }

        if (session('nemesusworlducp_failedadminlogin') >= 3) {
            return Redirect::back()->with('error', __('Du bist für den Login temporär gesperrt!'));
        }

        if (!empty($request->input('name')) && strlen($request->input('name')) > 2 && strlen($request->input('name')) <= 35 && !empty($request->input('password')) && strlen($request->input('password')) >= 6 && strlen($request->input('password')) <= 35) {
            if (Auth::attempt(['name' => $name, 'password' => $password . LoginController::Pepper, 'dsgvo_closed' => 0], true)) {
                $checkban = DB::table('bans')->where('banname', Auth::user()->name)->orWhere('identifier', Auth::user()->identifier)->first();
                $characters = DB::table('characters')->where('closed', 0)->where('userid', Auth::user()->id)->count();
                if(!$characters)
                {
                    session()->flash('error', __('Bitte erstell dir zuerst einen Charakter!'));
                    session()->forget('nemesusworlducp_adminlogin');
                    session()->forget('nemesusworlducp_failedadminlogin');
                    session()->forget('nemesusworlducp_lasttry');
                    session()->forget('google2fa');
                    session()->forget('nemesusworlducp_code');
                    session()->forget('nemesusworlducp_codetime');
                    session()->forget('nemesusworlducp_codeid');
                    session()->forget('nemesusworlducp_codeforumaccount');
                    Auth::logout();
                    return Redirect::back();
                }
                if (($checkban && $checkban->identifier != "n/A") || Auth::user()->ban > 0) {
                    if (Auth::user()->ban == 1) {
                        session()->flash('error', __('Du bist permanent gebannt, Grund: :grund!', ['grund' => Auth::user()->bantext]));
                    } else if (Auth::user()->ban > 1) {
                        session()->flash('error', __('Du bist noch bis zum :datum Uhr gebannt, Grund: :grund!', ['datum' => datum(Auth::user()->ban), 'grund' => Auth::user()->bantext]));
                    }
                    else
                    {
                        session()->flash('error', __('Du bist permanent gebannt, bitte melde dich bei uns im Support!'));
                    }
                    $logtext = Auth::user()->name . ' hat versucht sich ins UCP einzuloggen, obwohl er gebannt ist!';
                    DB::table('adminlogs')->insert(array('loglabel' => "ucplog", 'text' => $logtext, 'timestamp' => time(), 'ip' => $_SERVER["REMOTE_ADDR"]));
                    session()->forget('nemesusworlducp_adminlogin');
                    session()->forget('nemesusworlducp_failedadminlogin');
                    session()->forget('nemesusworlducp_lasttry');
                    session()->forget('google2fa');
                    session()->forget('nemesusworlducp_code');
                    session()->forget('nemesusworlducp_codetime');
                    session()->forget('nemesusworlducp_codeid');
                    session()->forget('nemesusworlducp_codeforumaccount');
                    Auth::logout();
                    return Redirect::back();
                }
                // Auf der Loginseite gewaehlte Sprache uebernehmen (nicht waehrend man im Spiel online ist, das Spiel speichert sie sonst wieder zurueck)
                if (Sprache::gueltig(session('nw_sprache')) && Auth::user()->online != 1) {
                    Sprache::speichern(Auth::user()->id, session('nw_sprache'));
                }
                DB::table('adminlogs')->insert(array('loglabel' => 'loginlog', 'text' => $name . ' hat sich erfolgreich ins UCP eingeloggt!', 'timestamp' => time(), 'ip' => $_SERVER['REMOTE_ADDR']));
                session()->forget('nemesusworlducp_failedadminlogin');
                session()->forget('nemesusworlducp_lasttry');
                session()->forget('google2fa');
                session()->forget('nemesusworlducp_code');
                session()->forget('nemesusworlducp_codetime');
                session()->forget('nemesusworlducp_codeid');
                session()->forget('nemesusworlducp_codeforumaccount');
                $request->session()->regenerate();
                return redirect::to('/home');
            }
        }
        $checkacc = DB::table('users')->where('name', $request->input('name'))->value('id');
        if ($checkacc) {
            DB::table('userlog')->insert(array('userid' => $checkacc, 'action' => 'Ungültiger UCP Login', 'timestamp' => time()));
        }
        session(['nemesusworlducp_failedadminlogin' => session('nemesusworlducp_failedadminlogin') + 1]);
        session(['nemesusworlducp_lasttry' => time() + (60 * 5)]);
        return Redirect::back()->with('error', __('Ungültiger Login!'));
    }
}
