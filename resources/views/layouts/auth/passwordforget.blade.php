@extends('layouts.auth.buehne')
@section('inhalt')
<h1>{{ __('Passwort vergessen') }}</h1>
@if (!\App\Support\Forum::aktiv())
<p>{{ __('Der Code wird über das Forum verschickt, und hier ist keins angebunden. Bitte lass dein Passwort von einem Admin zurücksetzen.') }}</p>
@else
<form method="POST" action="{{ route('resetPassword') }}">
    @csrf
    @if (!session('nemesusworlducp_code') || (session('nemesusworlducp_codetime') && time() > session('nemesusworlducp_codetime')))
    <label for="email">{{ __('E-Mail im Forum') }}</label>
    <input type="email" id="email" name="email" maxlength="64" autocomplete="email" required>
    <label for="name">{{ __('Accountname') }}</label>
    <input type="text" id="name" name="name" maxlength="35" autocomplete="username" required>
    <button type="submit">{{ __('Code anfordern') }}</button>
    @else
    <label for="code">{{ __('Wiederherstellungscode') }}</label>
    <input type="text" id="code" name="code" maxlength="4" inputmode="numeric" autocomplete="one-time-code" required autofocus>
    <button type="submit">{{ __('Neues Passwort anfordern') }}</button>
    @endif
</form>
@endif
<a class="nw-neben" href="/login">{{ __('Zurück zum Login') }}</a>
@endsection
