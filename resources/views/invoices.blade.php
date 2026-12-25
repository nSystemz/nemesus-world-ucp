@extends('layouts.master')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-12 mt-1">
        <div class="card card-primary card-outline">
            <div class="card-header">{{ __('Offene Rechnungen') }}</div>
            <div class="card-body">
                @include("layouts.template-parts.alert")
                @if (count($invoices))
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-primary">
                            <tr><th>#</th><th>{{ __('Empfänger') }}</th><th>{{ __('Art') }}</th><th>{{ __('Beschreibung') }}</th><th>{{ __('Zahlbar an') }}</th><th>{{ __('Datum') }}</th><th>{{ __('Betrag') }}</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($invoices as $data)
                            <tr>
                                <td>{{ $data->id }}</td>
                                <td>{{ $data->empfänger }}</td>
                                <td>{{ $data->modus }}</td>
                                <td>{{ $data->text }}</td>
                                <td>{{ $data->banknumber }}</td>
                                <td>{{ datum($data->timestamp) }}</td>
                                <td style="color:red">{{ number_format($data->value, 0, ',', '.') }}$</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="text-muted mb-0">{{ __('Bezahlen kannst du im Spiel über dein Smartphone.') }}</p>
                @else
                <p class="nw-leer">{{ __('Du hast keine offenen Rechnungen.') }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
