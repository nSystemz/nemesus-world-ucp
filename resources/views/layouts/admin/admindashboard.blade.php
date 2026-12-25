@php
use App\Http\Controllers\FunctionsController as FunctionsController;
@endphp
@extends('layouts.master')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="box box-default mt-1">
            <div class="card card-primary card-outline">
                <div class="card-header">{{ __('Admindashboard') }}</div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-sm-6 col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-users"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">{{ __('Registrierte Accounts') }}</span>
                                    <span class="info-box-number">
                                        {{$users}}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-md-3">
                            <div class="info-box mb-3">
                                <span class="info-box-icon bg-info elevation-1"><i class="fas fa-user"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">{{ __('Erstellte Charaktere') }}</span>
                                    <span class="info-box-number">{{$characters}}</span>
                                </div>
                            </div>
                        </div>
                        <div class="clearfix hidden-md-up"></div>
                        <div class="col-12 col-sm-6 col-md-3">
                            <div class="info-box mb-3">
                                <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-ban"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">{{ __('Gebannte Spieler') }}</span>
                                    <span class="info-box-number">{{$bans}}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-md-3">
                            <div class="info-box mb-3">
                                <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-file-alt"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">{{ __('Sanktionierte Spieler') }}</span>
                                    <span class="info-box-number">{{$punishments}}</span>
                                </div>
                            </div>
                        </div>
                        <div class="clearfix hidden-md-up"></div>
                        <div class="col-12 col-sm-6 col-md-3">
                            <div class="info-box mb-3">
                                <span class="info-box-icon bg-success elevation-1"><i class="fas fa-car"></i></span>

                                <div class="info-box-content">
                                    <span class="info-box-text">{{ __('Fahrzeuge') }}</span>
                                    <span class="info-box-number">{{$cars}}</span>
                                </div>
                            </div>
                        </div>
                        <div class="clearfix hidden-md-up"></div>
                        <div class="col-12 col-sm-6 col-md-3">
                            <div class="info-box mb-3">
                                <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-file"></i></span>

                                <div class="info-box-content">
                                    <span class="info-box-text">{{ __('Adminlogs') }}</span>
                                    <span class="info-box-number">{{$logs}}</span>
                                </div>
                            </div>
                        </div>
                        <div class="clearfix hidden-md-up"></div>
                        <div class="col-12 col-sm-6 col-md-3">
                            <div class="info-box mb-3">
                                <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-file"></i></span>

                                <div class="info-box-content">
                                    <span class="info-box-text">{{ __('Zeit seit Serverstart') }}</span>
                                    <span class="info-box-text">{{FunctionsController::timeAgo($server_created)}}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-md-3">
                            <div class="info-box mb-3">
                                <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-users"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">{{ __('Geöffnete Tickets / Bearbeitete Tickets') }}</span>
                                    <span class="info-box-number">{{$ticket1}} / {{$ticket2}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="card card-primary card-outline">
                            <div class="card-header">
                                <h3 class="card-title">{{ __('Teammitglieder') }}</h3>
                                <div class="card-tools">
                                    <span class="badge badge-danger">{{$admincount}} {{ __('Teammitglied/er') }}</span>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <ul class="users-list clearfix">
                                    @foreach ($admins as $data)
                                    <li>
                                        <img class="profile-user-img mb-2" src="{{ ($bilder[$data->selectedcharacterintern] ?? null) ?: '/images/portrait.svg' }}" alt="" onerror="this.onerror=null;this.src='/images/portrait.svg'">
                                        @if($data->selectedcharacterintern != -1)
                                        <strong><a class="users-list-name"
                                                href="/search/showAdmin/{{$data->selectedcharacterintern}}">{{$data->name}}</a></strong>
                                        @else
                                        <strong>{{$data->name}}</strong>
                                        @endif
                                        <span
                                            class="users-list-date mt-1">{{datum($data->admin_since, false)}}</span>
                                        <span
                                            class="users-list-name"><span>{{FunctionsController::getAdminRangName($data->adminlevel,$data->id)}}</span></span>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <form class="form-horizontal" method="POST" action="{{ route('adminLogout') }}">
                            @csrf
                            <button type="submit" class="btn btn-block btn-danger mt-3">{{ __('Adminlogout') }}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
