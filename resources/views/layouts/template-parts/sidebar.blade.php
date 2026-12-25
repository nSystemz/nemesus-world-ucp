@php
use App\Http\Controllers\FunctionsController as FunctionsController;
@endphp
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="/home/" class="brand-link">
        <img src="/images/logoklein.png" alt="{{ __('Nemesus-World Logo') }}" class="brand-image">
        <strong><span class="brand-text font-weight" style="font-family: 'Exo', sans-serif;">{{ __('Nemesus World') }}</span></strong>
    </a>
    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
            <div class="image">
                <span class="nw-kuerzel" title="{{ Auth::user()->name }} ({{ Auth::user()->online == 1 ? 'Online' : 'Offline' }})">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}<span class="nw-status {{ Auth::user()->online == 1 ? 'nw-online' : 'nw-offline' }}"></span></span>
            </div>
            <div class="info">
                <span class="d-block" style="color:white; font-family: 'Exo', sans-serif;">{{Auth::user()->name}} @if (Auth::user()->online == 1) <span
                        class="badge badge-success right ml-1">{{ __('Online') }}</span>@else<span
                        class="badge badge-danger right ml-1">{{ __('Offline') }}</span> @endif
                    <br />
                    @if (Auth::user()->selectedcharacter > -1)
                    <span class="text-muted" style="font-size: 12px">{{FunctionsController::getCharacterName(Auth::user()->selectedcharacterintern)}}</span></span>
                    @endif
            </div>
        </div>
        <form class="form-horizontal" method="POST" action="{{ route('searchUser') }}">
            @csrf
            <div class="form-inline">
                <div class="input-group">
                    <input class="form-control form-control-sidebar" name="search" id="search" type="search"
                        placeholder="{{ __('Suche') }}" aria-label="{{ __('Search') }}" maxlength="35"
                        autocomplete="off">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-sidebar">
                            <i class="fas fa-search fa-fw"></i>
                        </button>
                    </div>
                </div>
            </div>
        </form>
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-header">{{ __('ALLGEMEIN') }}</li>
                <li class="nav-item">
                    <a href="/home/" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>
                            {{ __('Account/Charakter') }}
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="/selectCharacter/" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>{{ __('Charakter wechseln') }}</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/home/" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>{{ __('Dashboard') }}</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/advertised/" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>{{ __('Geworbene Spieler') }}</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/twoFactor/" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>{{ __('Zwei-Faktor Login') }}</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/forum/" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>{{ __('Forumaccount') }}</p>
                            </a>
                        </li>
                        <li class="nav-item">
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="/cars/" class="nav-link">
                        <i class="fas fa-car nav-icon"></i>
                        <p>{{ __('Fahrzeuge') }}</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/selectBank/" class="nav-link">
                        <i class="fas fa-money-bill-alt nav-icon"></i>
                        <p>{{ __('Onlinebanking') }}</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/paydays/" class="nav-link">
                        <i class="fas fa-file-invoice-dollar nav-icon"></i>
                        <p>{{ __('Gehaltsabrechnungen') }}</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/invoices/" class="nav-link">
                        <i class="fas fa-receipt nav-icon"></i>
                        <p>{{ __('Rechnungen') }}</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/house/" class="nav-link">
                        <i class="fas fa-house-user nav-icon"></i>
                        <p>{{ __('Meine Häuser') }}</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/bizz/" class="nav-link">
                        <i class="fa-solid fa-shop nav-icon"></i>
                        <p>{{ __('Meine Businesse') }}</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/pictures/" class="nav-link">
                        <i class="fas fa-images nav-icon"></i>
                        <p>{{ __('Meine Bilder') }}</p>
                    </a>
                </li>
                @if(FunctionsController::getFaction('faction') > 0)
                <li class="nav-item">
                    <a href="/faction/" class="nav-link">
                        <i class="nav-icon fas fa-user-graduate"></i>
                        <p>
                            {{ __('Meine Fraktion') }}
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="/faction/" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>{{ __('Fraktionsinfos') }}</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/factionCars/" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>{{ __('Fraktionsfahrzeuge') }}</p>
                            </a>
                        </li>
                        @if(FunctionsController::getFaction('rang') >= 10)
                        <li class="nav-item">
                            <a href="/factionLog/" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>{{ __('Fraktionslog') }}</p>
                            </a>
                        </li>
                        @endif
                        @if(FunctionsController::getFaction('faction') == 1 && FunctionsController::getFaction('rang') >= 10)
                        <li class="nav-item">
                            <a href="/weaponLog/" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>{{ __('Waffenkammerlog') }}</p>
                            </a>
                        </li>
                        @endif
                        @if(FunctionsController::getFaction('faction') == 1 || FunctionsController::getFaction('faction') == 2 || FunctionsController::getFaction('faction') == 3 && FunctionsController::getFaction('rang') >= 10)
                        <li class="nav-item">
                            <a href="/weaponLog/" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>{{ __('Lagerlog') }}</p>
                            </a>
                        </li>
                        @endif
                        @if(FunctionsController::getFaction('faction') == 4 && FunctionsController::getFaction('rang') >= 10)
                        <li class="nav-item">
                            <a href="/govmoneyLog/" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>{{ __('Staatskassenlog') }}</p>
                            </a>
                        </li>
                        @endif
                        @if(FunctionsController::getFaction('faction') == 1 && FunctionsController::getFaction('rang') >= 10)
                        <li class="nav-item">
                            <a href="/asservatenKammerLog/" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>{{ __('Asservatenkammerlog') }}</p>
                            </a>
                        </li>
                        @endif
                    </ul>
                </li>
                @endif
                @if(FunctionsController::getGroup('group') > 0)
                <li class="nav-item">
                    <a href="/groups/" class="nav-link">
                        <i class="nav-icon fas fa-user-tie"></i>
                        <p>
                            {{ __('Meine Gruppierung') }}
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="/groups/" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>{{ __('Gruppierungsinfos') }}</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/groupCars/" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>{{ __('Fahrzeuge') }}</p>
                            </a>
                        </li>
                        @if(FunctionsController::getGroup('rang') >= 10)
                        <li class="nav-item">
                            <a href="/groupLogs/" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>{{ __('Gruppierungslog') }}</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/groupMoneyLog/" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>{{ __('Wirtschaftslog') }}</p>
                            </a>
                        </li>
                        @endif
                    </ul>
                </li>
                @endif
                <li class="nav-item">
                    <a href="/inaktiv/" class="nav-link">
                        <i class="fas fa-plane nav-icon"></i>
                        <p>{{ __('Inaktiv melden') }}</p>
                    </a>
                </li>
                <li class="nav-header">{{ __('SONSTIGES') }}</li>
                <li class="nav-item">
                    <a href="/magischeMuschel/" class="nav-link">
                        <i class="nav-icon fas fa-question-circle"></i>
                        <p>
                            {{ __('Magische Miesmuschel') }}
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/getStatistic/" class="nav-link">
                        <i class="nav-icon fas fa-chart-pie"></i>
                        <p>
                            {{ __('Statistiken') }}
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/avatar/" class="nav-link">
                        <i class="nav-icon fas fa-user-circle"></i>
                        <p>
                            {{ __('Avatar Generator') }}
                        </p>
                    </a>
                </li>
                <li class="nav-header">{{ __('Tickets') }}</li>
                <li class="nav-item">
                    <a href="/createTicket/" class="nav-link">
                        <i class="nav-icon fas fa-ticket-alt"></i>
                        <p>
                            {{ __('Ticket erstellen') }}
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/myTickets/" class="nav-link">
                        <i class="nav-icon fas fa-clipboard-list"></i>
                        <p>
                            {{ __('Meine Tickets') }}
                            <span
                                class="badge badge-info right">{{FunctionsController::countTickets(Auth::user()->id)}}</span>
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/archivTicketsPlayer/" class="nav-link">
                        <i class="nav-icon fas fa-clipboard-check"></i>
                        <p>
                            {{ __('Ticketarchiv') }}
                        </p>
                    </a>
                </li>
                @if (Auth::user()->adminlevel > FunctionsController::Kein_Admin)
                <li class="nav-header">{{ __('ADMINBEREICH') }}</li>
                @if (!session('nemesusworlducp_adminlogin'))
                <li class="nav-item">
                    <a href="/adminLogin/" class="nav-link">
                        <i class="nav-icon fas fa-wifi"></i>
                        <p>
                            {{ __('Adminlogin') }}
                        </p>
                    </a>
                </li>
                @else
                <li class="nav-item">
                    <a href="/adminDashboard/" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            {{ __('Admindashboard') }}
                        </p>
                    </a>
                </li>
                @if (Auth::user()->adminlevel >= FunctionsController::High_Administrator)
                <li class="nav-item">
                    <a href="/adminSettings/" class="nav-link">
                        <i class="nav-icon fas fa-cog"></i>
                        <p>
                            {{ __('Admineinstellungen') }}
                        </p>
                    </a>
                </li>
                @endif
                @if (Auth::user()->adminlevel >= FunctionsController::Administrator)
                <li class="nav-item">
                    <a href="/selectGroups/" class="nav-link">
                        <i class="nav-icon fas fa-user-tie"></i>
                        <p>
                            {{ __('Gruppierungen') }}
                        </p>
                    </a>
                </li>
                @endif
                @if (Auth::user()->adminlevel >= FunctionsController::Administrator)
                <li class="nav-item">
                    <a href="/selectFactions/" class="nav-link">
                        <i class="nav-icon fas fa-user-graduate"></i>
                        <p>
                            {{ __('Fraktionen') }}
                        </p>
                    </a>
                </li>
                @endif
                <li class="nav-item">
                    <a href="/adminLogs/" class="nav-link">
                        <i class="nav-icon fas fa-file-alt"></i>
                        <p>
                            {{ __('Adminlogs') }}
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/showInaktiv/" class="nav-link">
                        <i class="nav-icon fas fa-angle-double-right"></i>
                        <p>
                            {{ __('Sonstiges') }}
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        @if (Auth::user()->adminlevel >= FunctionsController::Manager)
                        <li class="nav-item">
                            <a href="/createChangelog/" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>
                                    {{ __('Changelog erstellen') }}
                                </p>
                            </a>
                        </li>
                        @endif
                        <li class="nav-item">
                            <a href="/showItems/" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>
                                    {{ __('Items') }}
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/showItemList/" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>
                                    {{ __('Itemliste') }}
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/showAnimationList/" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>
                                    {{ __('Animationsliste') }}
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/showFurniture/" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>
                                    {{ __('Möbelliste') }}
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/showInaktiv/" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>
                                    {{ __('Inaktivmeldungen') }}
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/getNameChanges/" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>
                                    {{ __('Namechanges') }}
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/archivTickets/" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>
                                    {{ __('Ticketarchiv (Allgemein)') }}
                                </p>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
            @endif
            @endif
        </nav>
    </div>
</aside>
