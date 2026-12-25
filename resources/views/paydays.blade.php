@extends('layouts.master')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-12 mt-1">
        <div class="card card-primary card-outline">
            <div class="card-header">{{ __('Gehaltsabrechnungen') }}</div>
            <div class="card-body">
                @include("layouts.template-parts.alert")
                @if (count($paydays))
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-primary">
                            <tr><th>#</th><th>{{ __('Datum') }}</th><th>{{ __('Summe') }}</th><th>{{ __('Details') }}</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($paydays as $data)
                            <tr>
                                <td>{{ $data->id }}</td>
                                <td>{{ datum($data->timestamp) }}</td>
                                <td style="color:{{ $data->total >= 0 ? 'green' : 'red' }}">{{ $data->total > 0 ? '+' : '' }}{{ number_format($data->total, 0, ',', '.') }}$</td>
                                <td><a class="btn btn-primary btn-sm" href="/paydays/{{ $data->id }}">{{ __('Ansehen') }}</a></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="nw-leer">{{ __('Für diesen Charakter gibt es noch keine Gehaltsabrechnung.') }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
