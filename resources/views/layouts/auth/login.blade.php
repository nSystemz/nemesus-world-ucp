@extends('layouts.auth.buehne')
@section('inhalt')
<h1>{{ __('User Control Panel') }}</h1>
<form method="POST" action="{{ route('postLogin') }}">
    @csrf
    <label for="name">{{ __('Benutzername') }}</label>
    <input type="text" id="name" name="name" maxlength="35" autocomplete="username" required autofocus>
    <label for="password">{{ __('Passwort') }}</label>
    <input type="password" id="password" name="password" maxlength="35" autocomplete="current-password" required>
    <button type="submit">{{ __('Login') }}</button>
</form>
<a class="nw-neben" href="/passwordForget">{{ __('Passwort vergessen?') }}</a>
@endsection
