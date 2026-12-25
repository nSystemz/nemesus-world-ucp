
<nav class="main-header navbar navbar-expand navbar-dark">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button" aria-label="Menü ein- und ausklappen"><i class="fas fa-bars"></i></a>
        </li>
    </ul>
    <span class="nw-gruss ml-2 d-none d-sm-inline">Viel Spaß im UCP, {{ Auth::user()->name }} · {{ datum(time()) }} Uhr</span>
    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <a class="nav-link" href="#" role="button" data-ucp-info aria-label="Infos zum UCP" title="Infos zum UCP">
                <i class="fas fa-info-circle"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="/signOut" role="button" aria-label="Ausloggen" title="Ausloggen">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </li>
    </ul>
</nav>
