@php
use App\Http\Controllers\HomeController as HomeController;
@endphp
@extends('layouts.master')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-12 mt-1">
        <div class="box box-default">
            <div class="box-header with-border">
            </div>
            <div class="card card-primary card-outline">
                <div class="card-header">{{ __('Statistik') }}</div>
                <div class="card-body">
                    @include("layouts.template-parts.alert")
                    <div style="display: flex; justify-content: center; align-items: center;">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card card card-primary card-outline">
                                <div class="card-header">
                                    <h3 class="card-title">{{ __('Allgemeine Statistiken') }}</h3>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive-md">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>{{ __('Statistikname') }}</th>
                                                    <th>{{ __('Statistik') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>{{ __('Erstellte Accounts') }}</td>
                                                    <td><span class="badge bg-info">{{$accounts}}</td>
                                                </tr>
                                                <tr>
                                                    <td>{{ __('Erstellte Charaktere') }}</td>
                                                    <td><span class="badge bg-info">{{$charaktere}}</td>
                                                </tr>
                                                <tr>
                                                    <td>{{ __('Fahrzeuge') }}</td>
                                                    <td><span class="badge bg-info">{{$cars}}</td>
                                                </tr>
                                                <tr>
                                                    <td>{{ __('Häuser') }}</td>
                                                    <td><span class="badge bg-info">{{$houses}}</td>
                                                </tr>
                                                <tr>
                                                    <td>{{ __('Teammitglieder') }}</td>
                                                    <td><span class="badge bg-info">{{$team}}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="card card card-primary card-outline">
                                <div class="card-header">
                                    <h3 class="card-title">{{ __('Die meisten Verbrechen') }}</h3>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive-md">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th style="width: 10px">#</th>
                                                    <th>{{ __('Name') }}</th>
                                                    <th>{{ __('Verbrechen') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                $counter = 1
                                                @endphp
                                                @foreach ($crimes as $data)
                                                <tr>
                                                    <td>{{$counter ++}}</td>
                                                    <td>{{$data->name}}</td>
                                                    <td><span class="badge bg-success">
                                                            {{$data->login_bonus}} {{ __('Verbrechen') }}</span></td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="card card card-primary card-outline">
                                <div class="card-header">
                                    <h3 class="card-title">{{ __('Die meisten Spielstunden') }}</h3>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive-md">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th style="width: 10px">#</th>
                                                    <th>{{ __('Name') }}</th>
                                                    <th>{{ __('Spielstunden') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                $counter = 1
                                                @endphp
                                                @foreach ($play_time as $data)
                                                <tr>
                                                    <td>{{$counter ++}}</td>
                                                    <td>{{$data->name}}</td>
                                                    <td><span class="badge bg-dark">{{ __('Spielstunden:') }}
                                                            {{$data->play_time}}{{ __('h') }}</span></td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            @if (count($shootingrange) > 0)
                            <div class="card card card-primary card-outline">
                                <div class="card-header">
                                    <h3 class="card-title">{{ __('Shootingrange') }}</h3>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive-md">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th style="width: 10px">#</th>
                                                    <th>{{ __('Name') }}</th>
                                                    <th>{{ __('Sekunden') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                $counter = 1
                                                @endphp
                                                @foreach ($shootingrange as $data)
                                                <tr>
                                                    <td>{{$counter ++}}</td>
                                                    <td>{{$data->name}}</td>
                                                    <td><span class="badge bg-dark">
                                                            {{$data->shootingrange}} {{ __('Sekunden') }}</span></td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <div class="card card card-primary card-outline">
                                <div class="card-header">
                                    <h3 class="card-title">{{ __('Den höchsten Loginbonus') }}</h3>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive-md">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th style="width: 10px">#</th>
                                                    <th>{{ __('Name') }}</th>
                                                    <th>{{ __('Tage in Folge') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                $counter = 1
                                                @endphp
                                                @foreach ($login_bonus as $data)
                                                <tr>
                                                    <td>{{$counter ++}}</td>
                                                    <td>{{$data->name}}</td>
                                                    <td><span class="badge bg-danger">{{ __('Loginbonus:') }}
                                                            {{$data->login_bonus}} {{ __('Tage') }}</span></td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="card card card-primary card-outline">
                                <div class="card-header">
                                    <h3 class="card-title">{{ __('Die meisten Tode') }}</h3>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive-md">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th style="width: 10px">#</th>
                                                    <th>{{ __('Name') }}</th>
                                                    <th>{{ __('Tode') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                $counter = 1
                                                @endphp
                                                @foreach ($tode as $data)
                                                <tr>
                                                    <td>{{$counter ++}}</td>
                                                    <td>{{$data->name}}</td>
                                                    <td><span class="badge bg-warning">{{ __('Tode:') }} {{$data->deaths}}</span>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="card card card-primary card-outline">
                                <div class="card-header">
                                    <h3 class="card-title">{{ __('Das höchste Level') }}</h3>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive-md">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th style="width: 10px">#</th>
                                                    <th>{{ __('Name') }}</th>
                                                    <th>{{ __('Level') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                $counter = 1
                                                @endphp
                                                @foreach ($level as $data)
                                                <tr>
                                                    <td>{{$counter ++}}</td>
                                                    <td>{{$data->name}}</td>
                                                    <td><span class="badge bg-primary">{{ __('Level:') }} {{$data->level}}</span>
                                                    </td>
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
    </div>
</div>
@endsection
