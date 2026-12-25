@php
use App\Http\Controllers\FunctionsController as FunctionsController;
@endphp
@extends('layouts.master')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-12 mt-1">
        <div class="box box-default">
            <div class="box-header with-border">
            </div>
            <div class="card card-primary card-outline">
                <div class="card-header">{{ __('Dashboard') }}</div>
                <div class="card-body">
                    @include("layouts.template-parts.alert")
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card card-primary">
                                <div class="card-header">
                                    <h3 class="card-title">{{ __('Charakterinfos') }}</h3>
                                </div>
                                <div class="card-body box-profile">
                                    @if(!empty($characters[Auth::user()->selectedcharacter]->screen))
                                    <div class="text-center">
                                        <img class="profile-user-img img-fluid img-circle" alt="" onerror="this.onerror=null;this.src='/images/portrait.svg'"
                                            src="{{$characters[Auth::user()->selectedcharacter]->screen}}">
                                    </div>
                                    @endif
                                    <h3 class="profile-username text-center">
                                        {{$characters[Auth::user()->selectedcharacter]->name}}</h3>
                                    <p class="text-muted text-center">
                                        @if($characters[Auth::user()->selectedcharacter]->gender == 1) {{ __('Männlich') }} @else
                                        {{ __('Weiblich') }} @endif</p>
                                    <p class="text-muted text-center">
                                        {{ FunctionsController::getFraktionsName($characters[Auth::user()->selectedcharacter]->faction) }}
                                        -
                                        {{ FunctionsController::getRangName($characters[Auth::user()->selectedcharacter]->rang,$characters[Auth::user()->selectedcharacter]->faction) }}
                                    </p>
                                    @if($characters[Auth::user()->selectedcharacter]->ck > 0 &&
                                    $characters[Auth::user()->selectedcharacter]->ck > time())
                                    <p class="text-muted text-center">
                                        <b style="color:green">{{ __('Aktive CK-Erlaubnis bis:') }}
                                            {{datum($characters[Auth::user()->selectedcharacter]->ck)}}</b>
                                    </p>
                                    @endif
                                    <ul class="list-group list-group-bordered">
                                        <li class="list-group-item ">
                                            <b>{{ __('Geburtsdatum') }}</b> <a
                                                class="float-right">{{$characters[Auth::user()->selectedcharacter]->birth}}</a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>{{ __('Geld') }}</b> <a
                                                class="float-right">{{$characters[Auth::user()->selectedcharacter]->cash}}$</a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>{{ __('Konto') }}</b> <a
                                                class="float-right">{{FunctionsController::getBankValueFromAll($characters[Auth::user()->selectedcharacter]->id)}}$</a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>{{ __('Größe') }}</b> <a
                                                class="float-right">{{$characters[Auth::user()->selectedcharacter]->size}}</a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>{{ __('Augenfarbe') }}</b> <a
                                                class="float-right">{{$characters[Auth::user()->selectedcharacter]->eyecolor}}</a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>{{ __('Job') }}</b> <a
                                                class="float-right">{{ FunctionsController::getJobName($characters[Auth::user()->selectedcharacter]->job) }}</a>
                                        </li>
                                        @include('layouts.template-parts.koerperwerte', ['c' => $characters[Auth::user()->selectedcharacter]])
                                        <li class="list-group-item">
                                            <div>
                                                <i class="fas fa-truck mr-1"></i>{{ __('Truckerskill:') }}
                                                {{FunctionsController::getSkillName($characters[Auth::user()->selectedcharacter]->truckerskill/45)}}
                                                <div class="progress progress-sm active mt-1">
                                                    <div class="progress-bar progress-bar-success progress-bar-striped"
                                                        role="progressbar" aria-valuenow="0" aria-valuemin="0"
                                                        aria-valuemax="100"
                                                        style="width: {{$characters[Auth::user()->selectedcharacter]->truckerskill/225*100}}%">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-2">
                                                <i class="fas fa-user-secret mr-1"></i>{{ __('Diebesskill:') }}
                                                {{FunctionsController::getSkillName($characters[Auth::user()->selectedcharacter]->thiefskill/25)}}
                                                <div class="progress progress-sm active mt-1">
                                                    <div class="progress-bar progress-bar-success progress-bar-striped"
                                                        role="progressbar" aria-valuenow="0" aria-valuemin="0"
                                                        aria-valuemax="100"
                                                        style="width: {{$characters[Auth::user()->selectedcharacter]->thiefskill/150*100}}%">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-2">
                                                <i class="fas fa-fish mr-1"></i>{{ __('Angelskill:') }}
                                                {{FunctionsController::getSkillName($characters[Auth::user()->selectedcharacter]->fishingskill/35)}}
                                                <div class="progress progress-sm active mt-1">
                                                    <div class="progress-bar progress-bar-success progress-bar-striped"
                                                        role="progressbar" aria-valuenow="0" aria-valuemin="0"
                                                        aria-valuemax="100"
                                                        style="width: {{$characters[Auth::user()->selectedcharacter]->fishingskill/175*100}}%">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-2">
                                                <i class="fas fa-bus mr-1"></i>{{ __('Busskill:') }}
                                                {{FunctionsController::getSkillName($characters[Auth::user()->selectedcharacter]->busskill/35)}}
                                                <div class="progress progress-sm active mt-1">
                                                    <div class="progress-bar progress-bar-success progress-bar-striped"
                                                        role="progressbar" aria-valuenow="0" aria-valuemin="0"
                                                        aria-valuemax="100"
                                                        style="width: {{$characters[Auth::user()->selectedcharacter]->busskill/175*100}}%">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-2">
                                                <i class="fas fa-solid fa-cow mr-1"></i>{{ __('Landwirtskill:') }}
                                                {{FunctionsController::getSkillName($characters[Auth::user()->selectedcharacter]->farmingskill/25)}}
                                                <div class="progress progress-sm active mt-1">
                                                    <div class="progress-bar progress-bar-success progress-bar-striped"
                                                        role="progressbar" aria-valuenow="0" aria-valuemin="0"
                                                        aria-valuemax="100"
                                                        style="width: {{$characters[Auth::user()->selectedcharacter]->farmingskill/150*100}}%">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-2">
                                                <i class="fas fa-solid fa-gun mr-1"></i>{{ __('Craftingskill:') }}
                                                {{FunctionsController::getSkillName($characters[Auth::user()->selectedcharacter]->craftingskill/25)}}
                                                <div class="progress progress-sm active mt-1">
                                                    <div class="progress-bar progress-bar-success progress-bar-striped"
                                                        role="progressbar" aria-valuenow="0" aria-valuemin="0"
                                                        aria-valuemax="100"
                                                        style="width: {{$characters[Auth::user()->selectedcharacter]->craftingskill/75*100}}%">
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        @php
                                        $licenses = explode("|",
                                        $characters[Auth::user()->selectedcharacter]->licenses);
                                        @endphp
                                        <li class="list-group-item" style="letter-spacing: 5px">
                                            <div style="display: flex; justify-content: center; align-items: center;">
                                                <strong class="float-right">
                                                    <i class="fas fa-id-card-alt" style="color:green;font-size: 16px"
                                                        data-toggle="tooltip" data-placement="top"
                                                        title="{{ __('Personalausweis') }}"></i>
                                                </strong>
                                                <strong class="float-right">
                                                    @if($licenses[0] == 1)
                                                    <i class="fas fa-car" style="color:green;font-size: 16px"
                                                        data-toggle="tooltip" data-placement="top"
                                                        title="{{ __('Führerschein') }}"></i>
                                                </strong>
                                                @elseif($licenses[0] > 1)
                                                <i class="fas fa-credit-card" style="color:#b4dd20;font-size: 16px"
                                                    data-toggle="tooltip" data-placement="top"
                                                    title="Führerschein (Sperre bis: {{(time() > $licenses[0]) ? "Abgelaufen" : datum($licenses[0])}})"></i>
                                                </strong>
                                                @else
                                                <i class="fas fa-car" style="color:red;font-size: 16px"
                                                    data-toggle="tooltip" data-placement="top" title="{{ __('Führerschein') }}"></i>
                                                </strong>
                                                @endif
                                                <strong class="float-right">
                                                    @if($licenses[1] == 1)
                                                    <i class="fas fa-motorcycle" style="color:green;font-size: 16px"
                                                        data-toggle="tooltip" data-placement="top"
                                                        title="{{ __('Motorradschein') }}"></i>
                                                </strong>
                                                @elseif($licenses[1] > 1)
                                                <i class="fas fa-credit-card" style="color:#b4dd20;font-size: 16px"
                                                    data-toggle="tooltip" data-placement="top"
                                                    title="Mottoradschein (Sperre bis: {{(time() > $licenses[1]) ? "Abgelaufen" : datum($licenses[1])}})"></i>
                                                </strong>
                                                @else
                                                <i class="fas fa-motorcycle" style="color:red;font-size: 16px"
                                                    data-toggle="tooltip" data-placement="top"
                                                    title="{{ __('Motorradschein') }}"></i>
                                                </strong>
                                                @endif
                                                <strong class="float-right">
                                                    @if($licenses[2] == 1)
                                                    <i class="fas fa-truck" style="color:green;font-size: 15px"
                                                        data-toggle="tooltip" data-placement="top"
                                                        title="{{ __('Truckerschein') }}"></i>
                                                </strong>
                                                @elseif($licenses[2] > 3)
                                                <i class="fas fa-truck" style="color:#b4dd20;font-size: 15px"
                                                    data-toggle="tooltip" data-placement="top"
                                                    title="Truckerschein (Sperre bis: {{time() > $licenses[2] ? "Abgelaufen" : datum($licenses[2])}})"></i>
                                                </strong>
                                                @else
                                                <i class="fas fa-truck" style="color:red;font-size: 15px"
                                                    data-toggle="tooltip" data-placement="top"
                                                    title="{{ __('Truckerschein') }}"></i>
                                                </strong>
                                                @endif
                                                <strong class="float-right">
                                                    @if($licenses[3] == 1)
                                                    <i class="fas fa-ship" style="color:green;font-size: 15px"
                                                        data-toggle="tooltip" data-placement="top"
                                                        title="{{ __('Bootsschein') }}"></i>
                                                </strong>
                                                @elseif($licenses[3] > 1)
                                                <i class="fas fa-credit-card" style="color:#b4dd20;font-size: 15px"
                                                    data-toggle="tooltip" data-placement="top"
                                                    title="Bootsschein (Sperre bis: {{(time() > $licenses[3]) ? "Abgelaufen" : datum($licenses[3])}})"></i>
                                                </strong>
                                                @else
                                                <i class="fas fa-ship" style="color:red;font-size: 15px"
                                                    data-toggle="tooltip" data-placement="top" title="{{ __('Bootsschein') }}"></i>
                                                </strong>
                                                @endif
                                                <strong class="float-right">
                                                    @if($licenses[4] == 1)
                                                    <i class="fas fa-plane" style="color:green;font-size: 15px"
                                                        data-toggle="tooltip" data-placement="top"
                                                        title="{{ __('Flugschein') }}"></i>
                                                </strong>
                                                @elseif($licenses[4] > 1)
                                                <i class="fas fa-credit-card" style="color:#b4dd20;font-size: 15px"
                                                    data-toggle="tooltip" data-placement="top"
                                                    title="Flugschein (Sperre bis: {{(time() > $licenses[4]) ? "Abgelaufen" : datum($licenses[4])}})"></i>
                                                </strong>
                                                @else
                                                <i class="fas fa-plane" style="color:red;font-size: 15px"
                                                    data-toggle="tooltip" data-placement="top" title="{{ __('Flugschein') }}"></i>
                                                </strong>
                                                @endif
                                                <strong class="float-right">
                                                    @if($licenses[5] == 1)
                                                    <i class="fas fa-credit-card" style="color:green;font-size: 15px"
                                                        data-toggle="tooltip" data-placement="top"
                                                        title="{{ __('Waffenschein') }}"></i>
                                                </strong>
                                                @elseif($licenses[5] > 3)
                                                <i class="fas fa-credit-card" style="color:#b4dd20;font-size: 15px"
                                                    data-toggle="tooltip" data-placement="top"
                                                    title="Waffenschein (Sperre bis: {{time() > $licenses[5] ? "Abgelaufen" : datum($licenses[5])}})"></i>
                                                </strong>
                                                @else
                                                <i class="fas fa-credit-card" style="color:red;font-size: 15px"
                                                    data-toggle="tooltip" data-placement="top" title="{{ __('Waffenschein') }}"></i>
                                                </strong>
                                                @endif
                                            </div>
                                        </li>
                                        @if (count($groups))
                                        <button type="button" class="btn btn-primary float-right mt-2"
                                            data-toggle="modal" data-target=".group-modal-lg">{{ __('Meine Gruppierungen') }}</button>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                            <div class="card card-primary">
                                <div class="card-header">
                                    <h3 class="card-title">{{ __('Sonstige Informationen') }}</h3>
                                </div>
                                <div class="card-body">
                                    <strong><i class="fas fa-book mr-1"></i> {{ __('Abschluss') }}</strong>
                                    <p class="text-muted">
                                        {{$characters[Auth::user()->selectedcharacter]->education}}
                                    </p>
                                    <hr>
                                    <strong><i class="fas fa-map-marker-alt mr-1"></i> {{ __('Herkunft') }}</strong>
                                    <p class="text-muted">{{$characters[Auth::user()->selectedcharacter]->origin}}</p>
                                    <hr>
                                    <strong><i class="fas fa-pencil-alt mr-1"></i> {{ __('Besondere Fähigkeiten') }}</strong>
                                    <p class="text-muted">
                                        <span
                                            class="tag tag-info">{{$characters[Auth::user()->selectedcharacter]->skills}}</span>
                                    </p>
                                    <hr>
                                    <strong><i class="far fa-file-alt mr-1"></i> {{ __('Aussehen') }}</strong>
                                    <p class="text-muted">{{$characters[Auth::user()->selectedcharacter]->appearance}}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="card card-primary card-outline">
                                <div class="card-header p-2">
                                    <ul class="nav nav-pills">
                                        <li class="nav-item"><a class="nav-link active" href="#activity"
                                                data-toggle="tab">{{ __('Weitere Infos') }}</a></li>
                                        @if (count($timeline))
                                        <li class="nav-item"><a class="nav-link" href="#timeline"
                                                data-toggle="tab">{{ __('Ereignisse') }}</a></li>
                                        @endif
                                        <li class="nav-item"><a class="nav-link" href="#settings"
                                                data-toggle="tab">{{ __('Einstellungen') }}</a></li>
                                        @php
                                        $items = null;
                                        if(strlen($characters[Auth::user()->selectedcharacter]->items) > 5)
                                        {
                                        $items = json_decode($characters[Auth::user()->selectedcharacter]->items);
                                        }
                                        @endphp
                                        @if ($items != null)
                                        <li class="nav-item"><a class="nav-link" href="#items"
                                                data-toggle="tab">{{ __('Inventar') }}</a></li>
                                        @endif
                                    </ul>
                                </div>
                                <div class="card-body">
                                    <div class="tab-content">
                                        <div class="active tab-pane" id="activity">
                                            <div style="display: flex; justify-content: center; align-items: center;">
                                                @if(Auth::user()->prison > 0)
                                                <span class="alert-danger mb-2 ml-2 mr-2 text-center">{{ __('Du befindest dich noch für') }}
                                                    <strong>{{Auth::user()->prison}} {{ __('Checkpoints') }}</strong> {{ __('im Prison!') }}</span>
                                                </span>
                                                @endif
                                            </div>
                                            <div style="display: flex; justify-content: center; align-items: center;">
                                                @if(count($inaktiv) > 0)
                                                @foreach($inaktiv as $data )
                                                <span class="alert-warning mb-2 text-center">{{ __('Du bist noch vom') }}
                                                    <strong>{{datum($data->date1, false)}}</strong> {{ __('bis zum') }}
                                                    <strong>{{datum($data->date2, false)}}</strong> {{ __('als inaktiv gemeldet, Grund:') }} {{$data->text}}!</span>
                                                @endforeach
                                                @endif
                                            </div>
                                            <ul class="list-group list-group-bordered mb-3">
                                                <li class="list-group-item">
                                                    <b>{{ __('Account-ID') }}</b> <a class="float-right">
                                                        {{Auth::user()->id}}</a>
                                                </li>
                                                <li class="list-group-item">
                                                    <b>{{ __('Accountname') }}</b> <a class="float-right">{{Auth::user()->name}}</a>
                                                </li>
                                                <li class="list-group-item">
                                                    <b>{{ __('Status') }}</b>
                                                    @if (Auth::user()->online == 1)
                                                    <a class="float-right" style="color:green">{{ __('Online') }}</a>
                                                    @else
                                                    <a class="float-right" style="color:red">{{ __('Offline') }}</a>
                                                    @endif
                                                </li>
                                                <li class="list-group-item">
                                                    <b>{{ __('Level') }}</b> <a class="float-right"><span
                                                            id="level">{{Auth::user()->level}}</span></a>
                                                    <div class="level-bar progress progress-sm active" id="level-bar">
                                                        <div class="progress-bar progress-bar-success progress-bar-striped"
                                                            role="progressbar" aria-valuenow="100" aria-valuemin="0"
                                                            aria-valuemax="100"
                                                            style="width: {{Auth::user()->play_points/((Auth::user()->level+1)*4)*100}}%">
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="list-group-item">
                                                    <b>{{ __('Spielstunden') }}</b> <a
                                                        class="float-right">{{Auth::user()->play_time}}</a>
                                                </li>
                                                <li class="list-group-item">
                                                    <b>{{ __('Erfahrungspunkte') }}</b> <a class="float-right"><span
                                                            id="play_points">{{Auth::user()->play_points}}</span></a>
                                                </li>
                                                <li class="list-group-item">
                                                    <b>{{ __('Kills') }}</b> <a class="float-right">{{Auth::user()->kills}}</a>
                                                </li>
                                                <li class="list-group-item">
                                                    <b>{{ __('Tode') }}</b> <a class="float-right">{{Auth::user()->deaths}}</a>
                                                </li>
                                                <li class="list-group-item">
                                                    @if(Auth::user()->deaths > 0)
                                                    <b>{{ __('K/D') }}</b> <a
                                                        class="float-right">{{ round(Auth::user()->kills / Auth::user()->deaths, 2) }}</a>
                                                    @else
                                                    <b>{{ __('K/D') }}</b> <a class="float-right">0</a>
                                                    @endif
                                                </li>
                                                <li class="list-group-item">
                                                    <b>{{ __('Verbrechen') }}</b> <a
                                                        class="float-right">{{Auth::user()->crimes}}</a>
                                                </li>
                                                <li class="list-group-item">
                                                    @if(Auth::user()->premium == 1 && Auth::user()->premium_time >
                                                    time())
                                                    <b><span style="color:#bf8970">{{ __('Premium') }}</span></b>
                                                    <a class="float-right">{{datum(Auth::user()->premium_time)}}
                                                    </a>
                                                    @elseif(Auth::user()->premium == 2 && Auth::user()->premium_time >
                                                    time())
                                                    <b><span style="color:#c0c0c0">{{ __('Premium') }}</span></b>
                                                    <a
                                                        class="float-right">{{datum(Auth::user()->premium_time)}}</a>
                                                    @elseif(Auth::user()->premium == 3 && Auth::user()->premium_time >
                                                    time())
                                                    <b><span style="color:#ffd700">{{ __('Premium') }}</span></b> <a
                                                        class="float-right">{{datum(Auth::user()->premium_time)}}</a>
                                                    @else
                                                    <b>{{ __('Premium') }}</b> <a class="float-right">{{ __('Nein') }}</a>
                                                    @endif
                                                </li>
                                                <li class="list-group-item">
                                                    <b>{{ __('Coins') }}</b> <a class="float-right">{{Auth::user()->coins}}</a>
                                                </li>
                                                <li class="list-group-item">
                                                    <b>{{ __('Loginbonus') }}</b> <a class="float-right">{{Auth::user()->login_bonus}} {{ __('Tage') }}</a>
                                                </li>
                                                <li class="list-group-item">
                                                    <b>{{ __('Nächste Gehaltsabrechnung') }}</b> <a class="float-right">{{ __('in') }} {{ max(0, 60 - $characters[Auth::user()->selectedcharacter]->payday_points) }} {{ __('Spielminuten') }}</a>
                                                </li>
                                                @include('layouts.template-parts.accountextras', ['u' => Auth::user()])
                                                <li class="list-group-item">
                                                    <b>{{ __('Letzter Login') }}</b> <a
                                                        class="float-right">{{datum(Auth::user()->last_login)}}</a>
                                                </li>
                                                <li class="list-group-item">
                                                    <b>{{ __('Registriert seit') }}</b> <a
                                                        class="float-right">{{datum(Auth::user()->account_created)}}</a>
                                                </li>
                                                <li class="list-group-item">
                                                    <b>{{ __('Letzte Speicherung') }}</b> <a
                                                        class="float-right">{{datum(Auth::user()->last_save)}}</a>
                                                </li>
                                                <li class="list-group-item">
                                                    <b>{{ __('Namechanges') }}</b> <a
                                                        class="float-right">{{Auth::user()->namechanges}}</a>
                                                </li>
                                                <li class="list-group-item">
                                                    @php
                                                    $warns = explode('|', Auth::user()->warns_text);
                                                    @endphp
                                                    <b>{{ __('Verwarnungen') }}</b> <a class="float-right"><span
                                                            style="color: red">{{Auth::user()->warns}}/5
                                                            @if(Auth::user()->warns > 0) -
                                                            @if($warns[0] != 'n/A') ( {{ $warns[0] }} @endif
                                                            @if($warns[1] != 'n/A'), {{ $warns[1] }} @endif
                                                            @if($warns[2] != 'n/A'), {{ $warns[2] }} @endif
                                                            @if($warns[3] != 'n/A'), {{ $warns[3] }} @endif
                                                            @if($warns[4] != 'n/A'), {{ $warns[4] }} @endif)</span>
                                                        @endif</a>
                                                </li>
                                                <li class="list-group-item mb-2">
                                                    <b>{{ __('Userakte') }}</b>
                                                    <button type="button" class="btn btn-primary float-right"
                                                        data-toggle="modal"
                                                        data-target=".userakte-modal-lg">{{ __('Ansehen') }}</button></a>
                                                </li>
                                            </ul>
                                        </div>
                                        @if (count($timeline))
                                        <div class="tab-pane" id="timeline">
                                            <!-- The timeline -->
                                            <div class="timeline timeline-inverse">
                                                <!-- timeline time label -->
                                                @foreach($timeline as $data )
                                                <div class="time-label">
                                                    <span class="bg-primary">
                                                        {{datum($data->timestamp)}}
                                                    </span>
                                                </div>
                                                <div>
                                                    @if($data->icon == 0)
                                                    <i class="fas fa-user bg-primary"></i>
                                                    @elseif ($data->icon == 1)
                                                    <i class="fas fa-clock bg-primary"></i>
                                                    @elseif ($data->icon == 2)
                                                    <i class="fas fa-plus bg-primary"></i>
                                                    @elseif ($data->icon == 3)
                                                    <i class="far fa-gem bg-yellow"></i>
                                                    @elseif ($data->icon == 4)
                                                    <i class="fas fa-user-tie bg-primary"></i>
                                                    @elseif ($data->icon == 5)
                                                    <i class="fas fa-car bg-primary"></i>
                                                    @endif
                                                    <div class="timeline-item">
                                                        <span class="time"><i class="far fa-clock"></i>
                                                            {{uhrzeit($data->timestamp)}}</span>
                                                        <h3 class="timeline-header">{{$data->text}}</h3>
                                                    </div>
                                                </div>
                                                @endforeach
                                                <div>
                                                    <i class="far fa-clock bg-gray"></i>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                        @if ($items != null)
                                        <div class="tab-pane" id="items">
                                            <label for="inputName">{{ __('Inventar') }}</label>
                                            <div class="table-responsive-md">
                                                <table class="table table-bordered">
                                                    <thead class="table-primary">
                                                        <tr>
                                                            <th>{{ __('Item-ID') }}</th>
                                                            <th>{{ __('Beschreibung') }}</th>
                                                            <th>{{ __('Menge') }}</th>
                                                            <th>{{ __('Gewicht') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if(count($items))
                                                        @foreach($items as $datai)
                                                        @if ($datai->type != 5 && $datai->type != 6)
                                                        <tr>
                                                            <td>{{$datai->itemid}}</td>
                                                            <td>{{$datai->description}} @if($datai->props &&
                                                                $datai->props != "n/A") <span
                                                                    class="badge badge-dark ml-2">{{$datai->props}}</span>
                                                                @endif</td>
                                                            <td>{{$datai->amount}}{{ __('x') }}</td>
                                                            <td>{{$datai->amount*$datai->weight}}{{ __('g') }}</td>
                                                            </td>
                                                        </tr>
                                                        @endif
                                                        @endforeach
                                                        @else
                                                        <div class="text-center mt-1">
                                                            <h3>{{ __('Keine Items vorhanden!') }}</h3>
                                                        </div>
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>
                                            @php $found = false; @endphp
                                            @foreach($items as $datai)
                                            @if ($datai->type == 5 || $datai->type == 6)
                                            @php $found = true; @endphp
                                            @if($found == true)
                                            @break
                                            @endif
                                            @endif
                                            @endforeach
                                            @if($found == true)
                                            <label for="inputName">{{ __('Waffen & Munition') }}</label>
                                            <div class="table-responsive-md">
                                                <table class="table table-bordered">
                                                    <thead class="table-primary">
                                                        <tr>
                                                            <th>{{ __('Item-ID') }}</th>
                                                            <th>{{ __('Beschreibung') }}</th>
                                                            <th>{{ __('Menge') }}</th>
                                                            <th>{{ __('Gewicht') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($items as $datai)
                                                        @if ($datai->type == 5 || $datai->type == 6)
                                                        @php $props = explode(",", $datai->props); @endphp
                                                        @if($datai->type == 6 || $props[1] == 0)
                                                        <tr>
                                                            <td>{{$datai->itemid}}</td>
                                                            <td>{{$datai->description}}@if(isset($props[1]) &&
                                                                !FunctionsController::isAMeeleWeapon($datai->description)
                                                                &&
                                                                $datai->description != "Taser") <span
                                                                    class="badge badge-dark ml-2">{{$props[0]}}</span>
                                                                @endif</td>
                                                            <td>{{$datai->amount}}{{ __('x') }}</td>
                                                            <td>{{FunctionsController::countItemWeight($datai)}}{{ __('g') }}</td>
                                                            </td>
                                                        </tr>
                                                        @endif
                                                        @if($datai->type == 5 && $props[1] == 1)
                                                        <tr style="color:lightblue">
                                                            <td>{{$datai->itemid}}</td>
                                                            <td>{{$datai->description}}@if(isset($props[1]) &&
                                                                !FunctionsController::isAMeeleWeapon($datai->description)
                                                                &&
                                                                $datai->description != "Taser") <span
                                                                    class="badge badge-dark ml-2">{{$props[0]}}</span>
                                                                @endif</td>
                                                            <td>{{$datai->amount}}{{ __('x') }}</td>
                                                            <td>{{FunctionsController::countItemWeight($datai)}}{{ __('g') }}</td>
                                                            </td>
                                                        </tr>
                                                        @endif
                                                        @endif
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                            @endif
                                        </div>
                                        @endif
                                        <div class="tab-pane" id="settings">
                                            <form class="form-horizontal" method="POST"
                                                action="{{ route('changeName') }}">
                                                @csrf
                                                <div class="form-group row">
                                                    <label for="inputName">{{ __('Accountname ändern') }}</label>
                                                    <div class="input-group input-group">
                                                        <input type="text" class="form-control"
                                                            placeholder="{{ __('Neuer Accountname') }}" id="name" name="name"
                                                            maxlength="35" autocomplete="off">
                                                        <span class="input-group-append">
                                                            <button type="submit"
                                                                class="btn btn-primary btn-flat ml-2">{{ __('Ändern') }}</button>
                                                        </span>
                                                    </div>
                                                </div>
                                            </form>
                                            <form class="form-horizontal" method="POST"
                                                action="{{ route('changePassword') }}">
                                                @csrf
                                                <div class="form-group row">
                                                    <label for="inputName">{{ __('Passwort ändern') }}</label>
                                                    <div class="input-group input-group">
                                                        <input type="password" class="form-control"
                                                            placeholder="{{ __('Neues Passwort') }}" maxlength="35" id="password"
                                                            name="password" autocomplete="off">
                                                        <span class="input-group-append">
                                                            <button type="submit"
                                                                class="btn btn-primary btn-flat ml-2">{{ __('Ändern') }}</button>
                                                        </span>
                                                    </div>
                                                </div>
                                            </form>
                                            <form class="form-horizontal" method="POST"
                                                action="{{ route('changeTheme') }}">
                                                @csrf
                                                <div class="form-group row">
                                                    @if(Auth::user()->theme == "dark")
                                                    <label for="inputName">{{ __('Themeauswahl (Aktuell: Darkmode)') }}</label>
                                                    @else
                                                    <label for="inputName">{{ __('Themeauswahl (Aktuell: Lightmode)') }}</label>
                                                    @endif
                                                    <div class="input-group input-group">
                                                        <select class="custom-select" name="newtheme" id="newtheme">
                                                            @if(Auth::user()->theme == "dark")
                                                            <option value="light">{{ __('Lightmode') }}</option>
                                                            @else
                                                            <option value="dark">{{ __('Darkmode') }}</option>
                                                            @endif
                                                        </select>
                                                        <span class="input-group-append">
                                                            <button type="submit"
                                                                class="btn btn-primary btn-flat ml-2">{{ __('Ändern') }}</button>
                                                        </span>
                                                    </div>
                                                </div>
                                            </form>
                                            <form class="form-horizontal" method="POST"
                                                action="{{ route('changeLanguage') }}">
                                                @csrf
                                                <div class="form-group row">
                                                    <label for="sprache">{{ __('Sprache / Language') }}</label>
                                                    <div class="input-group input-group">
                                                        <select class="custom-select" name="sprache" id="sprache">
                                                            @foreach (\App\Support\Sprache::LISTE as $code => $sprachname)
                                                            <option value="{{ $code }}" @selected(app()->getLocale() === $code)>{{ $sprachname }}</option>
                                                            @endforeach
                                                        </select>
                                                        <span class="input-group-append">
                                                            <button type="submit"
                                                                class="btn btn-primary btn-flat ml-2">{{ __('Ändern') }}</button>
                                                        </span>
                                                    </div>
                                                </div>
                                            </form>
                                            <form class="form-horizontal" method="POST"
                                                action="{{ route('changeUcpStatus') }}">
                                                @csrf
                                                <div class="form-group row">
                                                    @if($characters[Auth::user()->selectedcharacter]->ucp_privat == 0)
                                                    <label for="inputName">{{ __('UCP Profil (Aktuell: Öffentlich)') }}</label>
                                                    @else
                                                    <label for="inputName">{{ __('UCP Profil (Aktuell: Privat)') }}</label>
                                                    @endif
                                                    <div class="input-group input-group">
                                                        <select class="custom-select" name="ucpstatus" id="ucpstatus"
                                                            autocomplete="off">
                                                            @if($characters[Auth::user()->selectedcharacter]->ucp_privat
                                                            == 1)
                                                            <option style="background-color:#F08080;" value="0">
                                                                {{ __('Öffentlich') }}</option>
                                                            @else
                                                            <option style="background-color:#F08080;" value="1">{{ __('Privat') }}
                                                            </option>
                                                            @endif
                                                        </select>
                                                        <span class="input-group-append">
                                                            <button type="submit"
                                                                class="btn btn-primary btn-flat ml-2">{{ __('Ändern') }}</button>
                                                        </span>
                                                    </div>
                                                </div>
                                            </form>
                                            @if (count($namechanges))
                                            <label for="inputName" class="mt-3">{{ __('Namechanges (die letzten 50)') }}</label>
                                            <div class="table-responsive-md">
                                                <table class="table table-bordered">
                                                    <thead class="table-primary">
                                                        <tr>
                                                            <th>{{ __('Alter Name') }}</th>
                                                            <th>{{ __('Neuer Name') }}</th>
                                                            <th>{{ __('Datum') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($namechanges as $data2 )
                                                        <tr>
                                                            <td>{{$data2->oldname}}</td>
                                                            <td>{{$data2->newname}}</td>
                                                            <td>{{datum($data2->timestamp)}}
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                            @endif
                                            @if (count($userlog))
                                            <label for="inputName" class="mt-3">{{ __('Benutzerlog (die letzten 50)') }}</label>
                                            <div class="table-responsive-md">
                                                <table class="table table-bordered">
                                                    <thead class="table-primary">
                                                        <tr>
                                                            <th>{{ __('Aktion') }}</th>
                                                            <th>{{ __('Datum') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($userlog as $data3 )
                                                        <tr>
                                                            <td>{{$data3->action}}</td>
                                                            <td>{{datum($data3->timestamp)}}
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade userakte-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Userakte') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="{{ __('Close') }}">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="card-body">
                    <div class="table-responsive-md">
                        <table class="table table-bordered">
                            <thead class="table-primary">
                                @if (count($userfile))
                                <tr>
                                    <th>{{ __('Admin') }}</th>
                                    <th>{{ __('Folge') }}</th>
                                    <th>{{ __('Grund') }}</th>
                                    <th>{{ __('Zeit') }}</th>
                                </tr>
                                @endif
                            </thead>
                            <tbody>
                                @if (count($userfile))
                                @foreach($userfile as $data )
                                <tr>
                                    <td>{{$data->admin}}</td>
                                    <td><span class="badge bg-danger">{{$data->penalty}}</span></td>
                                    <td>
                                        {{$data->text}}
                                    </td>
                                    <td>
                                        {{datum($data->timestamp)}}</td>
                                </tr>
                                @endforeach
                                @else
                                <div class="text-center mt-1">
                                    <h3>{{ __('Keine Einträge vorhanden!') }}</h3>
                                </div>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Abbrechen') }}</button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade group-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Meine Gruppierungen') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="{{ __('Close') }}">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="card-body text-center">
                    <div class="table-responsive-md">
                        @if ($characters[Auth::user()->selectedcharacter]->mygroup != -1)
                        {{ __('Aktive Gruppierung:') }}
                        {{FunctionsController::getGroupName($characters[Auth::user()->selectedcharacter]->mygroup)}}
                        @endif
                        <table class="table table-bordered mt-2">
                            <thead class="table-primary">
                                <tr>
                                    <th>{{ __('Name') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($groups as $data )
                                <tr>
                                    <td>
                                        <a class="users-list-name"
                                            href="/setGroup/{{$data->groupsid}}">{{FunctionsController::getGroupName($data->groupsid)}}</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Abbrechen') }}</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
