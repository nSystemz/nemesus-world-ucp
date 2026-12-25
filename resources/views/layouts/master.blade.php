<!-- Nemesus World User Control Panel (GTA5 - FiveM) -->
<!-- Das UCP wurde von https://nemesus.de erstellt -->
<!-- Download: https://nemesus-world.de -->
<!-- Discord: https://discord.nemesus.de -->
<!-- Bei Fragen gerne an info@nemesus.de wenden! -->

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Nemesus World | User Control Panel by Nemesus.de') }}</title>
    <link rel="icon" type="image/png" href="{{asset('images/favicon.ico')}}" />
    @include('layouts.template-parts.head-scripts')
</head>
<body class="hold-transition sidebar-mini{{ Auth::user()->theme == 'light' ? '' : ' dark-mode' }}">
    <div class="preloader flex-column justify-content-center align-items-center">
        <img class="animation__wobble" src="/images/logoklein.png" alt="{{ __('Nemesus World') }}" height="70">
    </div>
    <div class="wrapper">
        @include('layouts.template-parts.navbar')
        @include('layouts.template-parts.sidebar')
        <div class="content-wrapper">
            <div class="content">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>
        </div>
        @include('layouts.template-parts.footer')
    </div>
    @include('layouts.template-parts.footer-scripts')
    @include('layouts.template-parts.ucp-info')
    @stack('scripts')
</body>
</html>
