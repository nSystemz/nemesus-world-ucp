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
                <div class="card-header">{{ __('Businessverwaltung') }}</div>
                <div class="card-body">
                    @include("layouts.template-parts.alert")
                    <div class="row">
                        @foreach($bizz as $data )
                        <div class="col-md-4 mt-1">
                            <div class="card card-primary card-outline mr-3 ml-2">
                                <div class="card-body box-profile">
                                    <p class="text-muted text-center">
                                        <i class="fa-solid fa-shop nav-icon" style="font-size: 4vh;color:green"></i>
                                    </p>
                                    <p class="text-muted text-center">
                                        {{$data->name}} - {{$data->id}}</p>
                                    <p class="text-muted text-center">
                                        <strong>{{ __('Aktueller Preis:') }} {{$data->price}}$</strong></p>
                                    <ul class="list-group list-group-bordered">
                                        <li class="list-group-item">
                                            <b>{{ __('Besitzer') }}</b> <a class="float-right"> {{$data->owner}}</a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>{{ __('Energielieferant') }}</b> <a class="float-right"> {{ \App\Http\Controllers\FunctionsController::getElecName($data->elec) }}</a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>{{ __('Preismultiplikator') }}</b> <a class="float-right"> {{ number_format($data->multiplier, 1, ',', '.') }}{{ __('x') }}</a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>{{ __('Produkte') }}</b> <a class="float-right"> {{$data->products}}{{ __('/2000 Stck') }}</a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>{{ __('Produktpreis') }}</b> <a class="float-right"> {{$data->prodprice}}$</a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>{{ __('Heutige Verkäufe') }}</b> <a class="float-right"> {{$data->selled}}{{ __('x') }}</a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>{{ __('Kasseninhalt') }}</b> <a class="float-right"> {{$data->cash}}$</a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>{{ __('Steuern') }}</b> <a class="float-right"> {{$data->govcash}}$</a>
                                        </li>
                                    </ul>
                                </div>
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
