<!-- Nemesus-World User Control Panel -->
<!-- Das UCP wurde von https://nemesus.de für Nemesus-World erstellt -->
<!-- Bei Fragen gerne an info@nemesus.de wenden! -->
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <title>{{ __('Nemesus World | User Control Panel by Nemesus.de') }}</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/nemesus-world.css') }}?v={{ filemtime(public_path('css/nemesus-world.css')) }}">
</head>
<body class="nw-buehne">
    {{-- Das Auto vom Ladebildschirm des Spiels --}}
    <div class="nw-strasse" aria-hidden="true">
        <div class="nw-auto">
            <i></i>
            <svg viewBox="0 0 130 36">
                <path d="M3 27 L3 18 Q4 14 12 13 L34 11 Q48 2 62 2 L78 2 Q90 3 99 12 L118 15 Q127 17 127 23 L127 27 Z" fill="#0b2033" stroke="#2a93ea" stroke-width="1.2"/>
                <path d="M41 11 Q50 5 61 5 L63 11 Z M67 5 L77 5 Q85 6 92 12 L68 11 Z" fill="#7fc0f2" opacity=".55"/>
                <rect x="2" y="17" width="5" height="4" fill="#ff5a4d"/><rect x="122" y="18" width="5" height="4" fill="#ffe2a0"/>
                <g fill="#050c13" stroke="#8fb4cf" stroke-width="2">
                    <g class="nw-rad"><circle cx="27" cy="27" r="7.5"/><path d="M27 21v12M21 27h12" stroke-width="1.2"/></g>
                    <g class="nw-rad"><circle cx="102" cy="27" r="7.5"/><path d="M102 21v12M96 27h12" stroke-width="1.2"/></g>
                </g>
            </svg>
        </div>
    </div>
    <main class="nw-tafel">
        <nav class="nw-sprachen" aria-label="{{ __('Sprache / Language') }}">
            @foreach (\App\Support\Sprache::LISTE as $code => $sprachname)
            <a href="{{ route('spracheLink', $code) }}" lang="{{ $code }}" @class(['aktiv' => app()->getLocale() === $code]) @if (app()->getLocale() === $code) aria-current="true" @endif>{{ strtoupper($code) }}</a>
            @endforeach
        </nav>
        <img class="nw-logo" src="/images/logo.png" alt="{{ __('Nemesus World') }}">
        @if ($message = session('error'))
        <p class="nw-info fehler" role="alert">{{ $message }}</p>
        @endif
        @if ($message = session('success'))
        <p class="nw-info" role="status">{{ $message }}</p>
        @endif
        @yield('inhalt')
    </main>
</body>
</html>
