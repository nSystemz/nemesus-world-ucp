@extends('layouts.auth.buehne')
@section('inhalt')
<h1>User Control Panel</h1>
<form method="POST" action="{{ route('postLogin') }}">
    @csrf
    <label for="name">Benutzername</label>
    <input type="text" id="name" name="name" maxlength="35" autocomplete="username" required autofocus>
    <label for="password">Passwort</label>
    <input type="password" id="password" name="password" maxlength="35" autocomplete="current-password" required>
    <button type="submit">Login</button>
</form>
<a class="nw-neben" href="/passwordForget">Passwort vergessen?</a>
@endsection
