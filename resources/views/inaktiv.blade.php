@php
use App\Http\Controllers\HomeController as HomeController;
@endphp
@extends('layouts.master')
@section('content')
<head>
    <link rel="stylesheet" href="{{asset('adminlte/plugins/daterangepicker/daterangepicker.css')}}">
</head>
<div class="row justify-content-center">
    <div class="col-md-12 mt-1">
        <div class="box box-default">
            <div class="box-header with-border">
            </div>
            <div class="card card-primary card-outline">
                <div class="card-header">{{ __('Inaktiv melden') }}</div>
                <div class="card-body">
                    <div style="display: flex; justify-content: center; align-items: center;">
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <!-- /.col -->
                            <div class="col-md-12">
                                @include("layouts.template-parts.alert")
                                <div class="card card-primary card-outline">
                                    <div class="col-md-12">
                                        <div class="col-md-12">
                                            <div style="display: flex; justify-content: center; align-items: center;">
                                                <img src="/images/urlaub.png" class="mt-2" width="90%"
                                                    style="max-width: 100px;max-height: 95px" />
                                            </div>
                                            @if(count($inaktiv) == 0)
                                            <div style="display: flex; justify-content: center; align-items: center;">
                                                <h6 class="mt-3 text-center">{{ __('Info: Hier kannst du dich inaktiv melden damit du keine begrenzten Ressourcen ingame wie z.B Häuser verlierst, wenn du keinen Grund angeben möchtest kannst du auch') }} <strong>{{ __('Privat') }}</strong>
                                                    {{ __('reinschreiben.') }}</h6>
                                            </div>
                                            <div style="display: flex; justify-content: center; align-items: center;">
                                                <h6 class="mt-3 text-center">{{ __('Andere Spieler können deine Inaktiviätsmeldung einsehen, sofern dein UCP Profil auf') }} <strong>{{ __('öffentlich') }}</strong>
                                                    {{ __('steht, beim Gameserver Login, wird die Inaktivitätsmeldung automatisch gelöscht!') }}</h6>
                                            </div>
                                            <div style="display: flex; justify-content: center; align-items: center;">
                                                <form class="form-horizontal" method="POST"
                                                    action="{{ route('setInaktiv') }}">
                                                    @csrf
                                                    <label class="mt-4">{{ __('Grund') }}</label>
                                            </div>
                                            <div style="display: flex; justify-content: center; align-items: center;">
                                                <input class="form-control text-center" placeholder="{{ __('z.B Urlaub') }}"
                                                    type="text" name="grund" id="grund" maxlength="35"
                                                    autocomplete="off">
                                            </div>
                                        </div>
                                        <div style="display: flex; justify-content: center; align-items: center;">
                                            <label class="mt-2">{{ __('Zeitraum') }}</label><br />
                                        </div>
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">
                                                        <i class="far fa-calendar-alt"></i>
                                                    </span>
                                                </div>
                                                <input class="form-control text-center" name="daterange" type="text"
                                                    maxlength="23" id="daterange" autocomplete="off">
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-block btn-primary mb-2 mt-3">{{ __('Inaktiv melden') }}</button>
                                        </form>
                                        @else
                                        @foreach($inaktiv as $data )
                                        <div style="display: flex; justify-content: center; align-items: center;">
                                            <h6 class="mt-3">{{ __('Info: Du bist noch vom') }} <strong
                                                    style="color:green">{{datum($data->date1, false)}}</strong>
                                                {{ __('bis zum') }}
                                                <strong
                                                    style="color:green">{{datum($data->date2, false)}}</strong>
                                                {{ __('als inaktiv gemeldet, benutze den Button unten um deine Inaktivitätsmeldung aufzuheben!') }}
                                            </h6>
                                        </div>
                                        <form class="form-horizontal" method="POST"
                                            action="{{ route('unsetInaktiv') }}">
                                            @csrf
                                            <button type="submit"
                                                class="btn btn-block btn-primary mb-2 mt-3">{{ __('Inaktivitätsmeldung aufheben') }}</button>
                                        </form>
                                        @endforeach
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
@push('scripts')
<script src="{{asset('adminlte/plugins/moment/moment.min.js')}}"></script>
<script src="{{asset('adminlte/plugins/daterangepicker/daterangepicker.js')}}"></script>
<script>
var date1 = moment();
var date2 = moment().add('days', 14);
$('input[name="daterange"]').daterangepicker({
    startDate: moment(),
    endDate: moment().add('days', 14),
    minDate: moment(),
    maxDate: moment().add('months', 6),
    showDropdowns: true,
    showWeekNumbers: true,
    timePicker: false,
    timePickerIncrement: 1,
    timePicker12Hour: false,
    ranges: {
        [@json(__('Heute'))]: [moment(), moment()],
        [@json(__('Gestern'))]: [moment().subtract('days', 1), moment().subtract('days', 1)],
        [@json(__('Letzten 7 Tage'))]: [moment().subtract('days', 6), moment()],
        [@json(__('Letzten 30 Tage'))]: [moment().subtract('days', 29), moment()],
        [@json(__('Dieser Monat'))]: [moment().startOf('month'), moment().endOf('month')],
        [@json(__('Letzter Monat'))]: [moment().subtract('month', 1).startOf('month'), moment().subtract('month', 1)
        .endOf('month')]
        },
        opens: 'left',
        format: 'DD.MM.YYYY',
        separator: ' to ',
        locale: {
        format: 'DD.MM.YYYY',
        applyLabel: @json(__('Bestätigen')),
        cancelLabel: @json(__('Abbrechen')),
        fromLabel: @json(__('Von')),
        toLabel: @json(__('Bis')),
        customRangeLabel: @json(__('Benutzerdefiniert')),
        daysOfWeek: [@json(__('So')), @json(__('Mo')), @json(__('Di')), @json(__('Mi')), @json(__('Do')), @json(__('Fr')), @json(__('Sa'))],
        monthNames: [@json(__('Januar')), @json(__('Februar')), @json(__('März')), @json(__('April')), @json(__('Mai')), @json(__('Juni')), @json(__('Juli')), @json(__('August')), @json(__('September')),@json(__('Oktober')), @json(__('November')), @json(__('Dezember'))],
        firstDay: 1
        },
    },
    function (start, end) {
        date1 = start;
        date2 = end;
        console.log(start.format('DD.MM.YYYY'));
    }
);
function postInactiv() {
    window.location.href = "{{URL::to('setInactiv')}}" + "/" + date1 + "/" + date2;
}
</script>
@endpush
