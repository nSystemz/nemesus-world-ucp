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
                <div class="card-header">{{ __('Fahrzeugverwaltung') }}</div>
                <div class="card-body">
                    @include("layouts.template-parts.alert")
                    <div class="row">
                        @foreach($vehicles as $data )
                        <div class="card card-primary card-outline ml-2 mr-4">
                            <div class="card-body box-profile">
                                <h3 class="profile-username text-center">
                                    {{$data->vehiclename}}[{{$data->id}}]</h3>
                                @if(strlen($data->plate) > 3)
                                <p class="text-muted text-center">{{ __('Kennzeichen:') }} {{$data->plate}} - <span
                                        style="color: green">{{ __('Zugelassen') }}</span></p>
                                @else
                                <p class="text-muted text-center">{{ __('Kennzeichen: Nicht vorhanden -') }} <span
                                        style="color: red">{{ __('Nicht zugelassen') }}</span></p>
                                @endif
                                <ul class="list-group list-group-bordered mb-3">
                                    <li class="list-group-item">
                                        <b>{{ __('Zustand') }}</b> <a class="float-right" @php $health=explode("|",$data->health);
                                            @endphp
                                            id="health">{{$health[2]/1000*100}}%</a>
                                        <div class="progress">
                                            <div class="progress-bar progress-bar-error progress-bar-striped progress-bar1"
                                                role="progressbar" aria-valuenow="40" aria-valuemin="0"
                                                aria-valuemax="100" style="width: {{$health[2]/1000*100}}%">
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item">
                                        <b>{{ __('Tank') }} </b> <a class="float-right" id="fuel">{{$data->fuel}}{{ __('l') }}</a>
                                    </li>
                                    <li class="list-group-item">
                                        <b>{{ __('Öl') }}</b> <a class="float-right" id="oel">{{$data->oel/100*100}}%</a>
                                        <div class="progress">
                                            <div class="progress-bar progress-bar-warning progress-bar-striped progress-bar3"
                                                role="progressbar" aria-valuenow="40" aria-valuemin="0"
                                                aria-valuemax="100" style="width: {{$data->oel/100*100}}%">
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item">
                                        <b>{{ __('Batterie') }}</b> <a class="float-right"
                                            id="battery">{{$data->battery/100*100}}%</a>
                                        <div class="progress">
                                            <div class="progress-bar progress-bar-warning progress-bar-striped progress-bar2"
                                                role="progressbar" aria-valuenow="40" aria-valuemin="0"
                                                aria-valuemax="100" style="width: {{$data->battery/100*100}}%">
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item">
                                        @if($data->status == 0)
                                        <b>{{ __('Status') }} </b> <a style="color:green" class="float-right">{{ __('Offen') }}</a>
                                        @else
                                        <b>{{ __('Status') }} </b> <a  style="color:red"class="float-right">{{ __('Verschlossen') }}</a>
                                        @endif
                                    </li>
                                    <li class="list-group-item">
                                        @if($data->engine == 0)
                                        <b>{{ __('Motor') }} </b> <a class="float-right">{{ __('Aus') }}</a>
                                        @else
                                        <b>{{ __('Motor') }} </b> <a class="float-right">{{ __('An') }}</a>
                                        @endif
                                    </li>
                                    <li class="list-group-item">
                                        <b>{{ __('Kilometer') }}</b> <a class="float-right">{{$data->kilometre}} {{ __('KM') }}</a>
                                    </li>
                                    <li class="list-group-item">
                                        @if ($data->tuev > 5)
                                        <b>{{ __('TÜV') }} </b> <a class="float-right"
                                            style="color:green">{{datum($data->tuev)}}</a>
                                        @elseif ($data->tuev == 2)
                                        <b>{{ __('TÜV') }}</b> <a class="float-right" style="color:green">{{ __('Ja') }}</a>
                                        @else
                                        <b>{{ __('TÜV') }}</b> <a class="float-right" style="color:red">{{ __('Nein') }}</a>
                                        @endif
                                    </li>
                                    @if(!str_contains($data->owner, 'character'))
                                    <li class="list-group-item">
                                        <b>{{ __('Ab Rang') }}</b> <a class="float-right">{{$data->rang}}</a>
                                    </li>
                                    @endif
                                    @if(str_contains($data->garage, 'admin'))
                                        <button type="button" class="btn btn-danger mt-1 mb-1" disabled>{{ __('Gesperrt') }}</button>
                                    @endif
                                </ul>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
