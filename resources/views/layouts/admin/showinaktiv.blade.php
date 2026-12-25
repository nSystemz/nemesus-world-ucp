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
                <div class="card-header">{{ __('Inaktiv gemeldete Spieler') }}</div>
                <div class="card-body">
                    @include("layouts.template-parts.alert")
                    <div style="display: flex; justify-content: center; align-items: center;">
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <!-- /.col -->
                            <div class="col-md-12">
                                <div class="card card-primary card-outline">
                                    <div class="col-md-12">
                                        @if (count($inaktiv))
                                        <label for="inputName" class="mt-3">{{ __('Inaktiv gemeldete Spieler') }}</label>
                                        <div class="table-responsive-md">
                                        <table class="table table-bordered">
                                            <thead class="table-primary">
                                                <tr>
                                                    <th>{{ __('Name') }}</th>
                                                    <th>{{ __('Vom') }}</th>
                                                    <th>{{ __('Bis') }}</th>
                                                    <th>{{ __('Grund') }}</th>
                                                    @if (Auth::user()->adminlevel > FunctionsController::Kein_Admin && Auth::user()->adminlevel > FunctionsController::Administrator)
                                                    <th>{{ __('Aktion') }}</th>
                                                    @endif
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($inaktiv as $data )
                                                <tr>
                                                    <td>{{FunctionsController::getUserName($data->userid)}}</td>
                                                    <td>{{datum($data->date1, false)}}</td>
                                                    <td>{{datum($data->date2, false)}}</td>
                                                    <td>{{$data->text}}</td>
                                                    @if (Auth::user()->adminlevel > FunctionsController::Kein_Admin && Auth::user()->adminlevel >= FunctionsController::Administrator)
                                                    <td>
                                                        <form method="post" action="{{ route('deleteInaktiv') }}">
                                                            @csrf
                                                            <input type="hidden" name="id" value="{{$data->id}}"
                                                                autocomplete="off">
                                                            <button class="btn btn-danger btn-sm" type="submit">
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                    @endif
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        </div>
                                        @else
                                        <div class="text-center mt-1">
                                            <h3>{{ __('Keine Inaktivitätsmeldungen vorhanden!') }}</h3>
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
@endsection
