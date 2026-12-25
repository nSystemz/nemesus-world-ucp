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
                <div class="card-header">{{ __('Fraktionsinfos') }}</div>
                <div class="card-body">
                    @include("layouts.template-parts.alert")
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card card-primary">
                                <div class="card-header">
                                    <h3 class="card-title">{{ __('Fraktionsinfos') }}</h3>
                                </div>
                                <div class="card-body box-profile">
                                    <h3 class="profile-username text-center">
                                        {{$faction->name}}</h3>
                                    <p class="text-muted text-center">
                                        {{ __('Gegründet am:') }} {{datum($faction->created)}}</p>
                                    <ul class="list-group list-group-bordered">
                                        <li class="list-group-item ">
                                            <b>{{ __('Leitung') }}</b> <a
                                                class="float-right">{{FunctionsController::getCharacterName($faction->leader)}}</a>
                                        </li>
                                        <li class="list-group-item ">
                                            <b>{{ __('Aktuelle Mitglieder') }}</b> <a class="float-right">{{$members}}</a>
                                        </li>
                                        <li class="list-group-item ">
                                            <b>{{ __('Mitglieder seid Gründung') }}</b> <a
                                                class="float-right">{{$faction->members}}</a>
                                        </li>
                                        <li class="list-group-item ">
                                            <b>{{ __('Fahrzeuge') }}</b> <a class="float-right">{{$cars}}</a>
                                        </li>
                                        <li class="list-group-item ">
                                            <b>{{ __('Dienstzeit (Woche)') }}</b> <a class="float-right">{{$dutytime}}{{ __('h') }}</a>
                                        </li>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="table-responsive-md">
                                <table class="table table-bordered">
                                    <thead class="table-primary">
                                        <tr>
                                            <th>{{ __('Name') }}</th>
                                            <th>{{ __('Mitglied seit') }}</th>
                                            <th>{{ __('Dienstzeit (Woche)') }}</th>
                                            <th>{{ __('Rang') }}</th>
                                            @desktop
                                            <th>{{ __('Verwaltung') }}</th>
                                            @enddesktop
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($characters as $data )
                                        <tr>
                                            <td>{{$data->name}}
                                                @if($data->online) <span class="badge badge-success">{{ __('Online') }}</span></td>
                                            @else
                                            <span class="badge badge-danger">{{ __('Offline') }}</span> @if($data->swat == 1)<span
                                                class="badge badge-primary ml-1">{{ __('SWAT') }}</span>@endif</td>
                                            @endif</td>
                                            <td>{{datum($data->faction_since)}}</td>
                                            <td><span class="badge badge-info">{{$data->faction_dutytime}}{{ __('h') }}</span></td>
                                            <td><span
                                                    class="badge badge-primary">{{ FunctionsController::getRangName($data->rang,$data->faction) }}
                                                    ({{$data->rang}})</span></td>
                                            @desktop
                                            @if(($checkfaction->rang >= 10 && $checkfaction->rang > $data->rang &&
                                            $checkfaction->id != $data->id && $data->id != $faction->leader) ||
                                            $checkfaction->id == $faction->leader)
                                            <td>
                                                <div class="row">
                                                    @if($faction->id == 1)
                                                    <form method="post" class="ml-2"
                                                        action="{{ route('factionSwat') }}">
                                                        @csrf
                                                        <input type="hidden" name="id" value="{{$data->id}}"
                                                            autocomplete="off">
                                                        <button class="btn btn-info btn-sm" type="submit">
                                                            <i class="fa-solid fa-gun"></i>
                                                        </button>
                                                    </form>
                                                    @endif
                                                    <form class="ml-1" method="post"
                                                        action="{{ route('factionUprank') }}">
                                                        @csrf
                                                        <input type="hidden" name="id" value="{{$data->id}}"
                                                            autocomplete="off">
                                                        <button class="btn btn-info btn-sm" type="submit">
                                                            <i class="fas fa-plus"></i>
                                                        </button>
                                                    </form>
                                                    <form class="ml-1" method="post"
                                                        action="{{ route('factionDownrank') }}">
                                                        @csrf
                                                        <input type="hidden" name="id" value="{{$data->id}}"
                                                            autocomplete="off">
                                                        <button class="btn btn-info btn-sm" type="submit">
                                                            <i class="fas fa-minus"></i>
                                                        </button>
                                                    </form>
                                                    <form class="ml-1" method="post"
                                                        action="{{ route('factionKick') }}">
                                                        @csrf
                                                        <input type="hidden" name="id" value="{{$data->id}}"
                                                            autocomplete="off">
                                                        <button class="btn btn-info btn-sm" type="submit">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                            @else
                                            <td><span class="badge badge-danger">{{ __('Keine Berechtigung') }}</span></td>
                                            @endif
                                            @enddesktop
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
