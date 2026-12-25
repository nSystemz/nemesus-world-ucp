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
                <div class="card-header">{{ __('Meine Tickets') }}</div>
                <div class="card-body">
                    @include("layouts.template-parts.alert")
                    <div class="row">
                        <div class="col-md-12">
                            @if (count($mytickets))
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                                </div>
                                <input type="text" class="form-control" onkeyup="searchLog()" id="searchtext"
                                    name="searchtext" placeholder="{{ __('Suche') }}" maxlength="55">
                            </div>
                            @endif
                            <div class="card card-primary card-outline">
                                <div class="col-md-12">
                                    <div class="table-responsive-md mt-2">
                                        @if (count($mytickets))
                                        <table id="logtable" name="logtable" class="table table-bordered"
                                            style="width:100%">
                                            <thead class="table-primary">
                                                <tr id="tablehead" class="tablehead">
                                                    <th>{{ __('ID') }}</th>
                                                    <th>{{ __('Titel') }}</th>
                                                    <th>{{ __('Prio') }}</th>
                                                    <th>{{ __('Ersteller') }}</th>
                                                    <th>{{ __('Bearbeiter') }}</th>
                                                    <th>{{ __('Status') }}</th>
                                                    <th>{{ __('Erstellungsdatum') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($mytickets as $data )
                                                <tr>
                                                    <td>{{$data->id}}</td>
                                                    <td><a href="/showTicket/{{$data->id}}"
                                                            style="color:rgba(255, 255, 255, 0.685)">{{$data->title}}</a>
                                                    </td>
                                                    @if($data->prio == 'low')
                                                    <td><span class="badge bg-primary ml-1">{{ __('Niedrig') }}</span></td>
                                                    @elseif ($data->prio == 'middle')
                                                    <td><span class="badge bg-warning ml-1">{{ __('Mittel') }}</span></td>
                                                    @else
                                                    <td><span class="badge bg-danger ml-1">{{ __('Hoch') }}</span></td>
                                                    @endif
                                                    <td>{{FunctionsController::getUserName($data->userid)}}</td>
                                                    <td>{{FunctionsController::getUserNameTicket($data->admin)}}</td>
                                                    <td><span
                                                            class="badge bg-primary">{{FunctionsController::getTicketStatus($data->status)}}</span>
                                                    </td>
                                                    <td>{{datum($data->timestamp)}}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        @else
                                        <div class="text-center">
                                            <h3>{{ __('Keine Tickets vorhanden!') }}</h3>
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
<script>
    function searchLog() {
        const trs = document.querySelectorAll('#logtable tr:not(.tablehead)');
        const filter = document.querySelector('#searchtext').value;
        const regex = new RegExp(filter, 'i');
        const isFoundInTds = (td) => regex.test(td.innerHTML);
        const isFound = (childrenArr) => childrenArr.some(isFoundInTds);
        const setTrStyleDisplay = ({
            style,
            children
        }) => {
            style.display = isFound([...children]) ? '' : 'none';
        };
        trs.forEach(setTrStyleDisplay);
    }
</script>
@endpush
