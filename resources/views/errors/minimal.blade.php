<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') {{ __('| Nemesus World') }}</title>
    <link rel="stylesheet" href="/css/fonts.css">
    <link rel="stylesheet" href="/css/nemesus-world.css">
</head>
<body class="nw-buehne">
    <main class="nw-tafel">
        <img class="nw-logo" src="/images/logo.png" alt="{{ __('Nemesus World') }}">
        <p class="nw-code">@yield('code')</p>
        <h1>@yield('message')</h1>
        <a class="nw-knopf" href="/">{{ __('Zur Startseite') }}</a>
    </main>
</body>
</html>
