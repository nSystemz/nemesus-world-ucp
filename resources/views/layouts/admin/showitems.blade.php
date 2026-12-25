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
                <div class="card-header">{{ __('Items') }}</div>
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
                                        @if (count($items))
                                        <label for="inputName" class="mt-3">{{ __('Items') }}</label>
                                        <div class="input-group mb-3 mt-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                            </div>
                                            <input type="text" class="form-control" onkeyup="searchLog()" id="searchtext"
                                                name="searchtext" placeholder="{{ __('Suche') }}" maxlength="55">
                                        </div>
                                        <div class="table-responsive-md">
                                        <table class="table table-bordered">
                                            <thead class="table-primary">
                                                <tr>
                                                    <th>{{ __('Item-ID') }}</th>
                                                    <th>{{ __('Besitzer') }}</th>
                                                    <th>{{ __('Identifizierer') }}</th>
                                                    <th>{{ __('Itemname') }}</th>
                                                    <th>{{ __('Menge') }}</th>
                                                    <th>{{ __('Gewicht') }}</th>
                                                    <th>{{ __('Position') }}</th>
                                                    <th>{{ __('Letztes Update') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody id="logtable">
                                                @foreach($items as $data )
                                                @if($data->type != 5 && $data->type != 6)
                                                <tr>
                                                    <td>{{$data->itemid}}</td>
                                                    @if($data->ownerid != -1)
                                                        <td>{{FunctionsController::getCharacterName($data->ownerid)}}</td>
                                                    @else
                                                        <td>{{ __('Kein Besitzer') }}</td>
                                                    @endif
                                                    @if(str_contains($data->owneridentifier,"evidence"))
                                                    <td>{{ __('Asservatenkammer') }}</td>
                                                    @else
                                                        <td>{{$data->owneridentifier}}</td>
                                                    @endif
                                                    <td>{{$data->description}} @if($data->props != "n/A" && strlen($data->props) > 5)<br/><span
                                                        class="badge badge-dark">{{$data->props}}</span>@endif</td>
                                                    <td>{{$data->amount}}{{ __('x') }}</td>
                                                    <td>{{FunctionsController::countItemWeight($data)}}{{ __('g') }}</td>
                                                    @if($data->posx)
                                                    <td>{{$data->posx}}, {{$data->posy}}, {{$data->posz}}, {{$data->dimension}}</td>
                                                    @else
                                                    <td>{{ __('Keine Position') }}</td>
                                                    @endif
                                                    <td>{{datum($data->lastupdate, false)}}</td>
                                                </tr>
                                                @else
                                                <tr style="color:lightblue">
                                                    <td>{{$data->itemid}}</td>
                                                    @if($data->ownerid != -1)
                                                        <td>{{FunctionsController::getCharacterName($data->ownerid)}}</td>
                                                    @else
                                                        <td>{{ __('Kein Besitzer') }}</td>
                                                    @endif
                                                    @if(str_contains($data->owneridentifier,"Furniture-"))
                                                        <td>{{ __('Furniture') }}</td>
                                                    @else
                                                        <td>{{$data->owneridentifier}}</td>
                                                    @endif
                                                    <td>{{$data->description}} @if($data->props != "n/A" && strlen($data->props) > 5)<br/><span
                                                        class="badge badge-dark">{{$data->props}}</span>@endif</td>
                                                    <td>{{$data->amount}}{{ __('x') }}</td>
                                                    <td>{{$data->amount*$data->weight}}{{ __('g') }}</td>
                                                    @if($data->posx)
                                                    <td>{{$data->posx}}, {{$data->posy}}, {{$data->posz}}, {{$data->dimension}}</td>
                                                    @else
                                                    <td>{{ __('Keine Position') }}</td>
                                                    @endif
                                                    <td>{{datum($data->lastupdate, false)}}</td>
                                                </tr>
                                                @endif
                                                @endforeach
                                            </tbody>
                                        </table>
                                        </div>
                                        @else
                                        <div class="text-center mt-1">
                                            <h3>{{ __('Keine Items vorhanden!') }}</h3>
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
function searchLog()
{
    const trs = document.querySelectorAll('#logtable tr:not(.tablehead)');
    const filter = document.querySelector('#searchtext').value;
    const regex = new RegExp(filter, 'i');
    const isFoundInTds = (td) => regex.test(td.innerHTML);
    const isFound = (childrenArr) => childrenArr.some(isFoundInTds);
    const setTrStyleDisplay = ({ style, children }) => {
    style.display = isFound([...children]) ? '' : 'none';
  };
  trs.forEach(setTrStyleDisplay);
}
</script>
@endpush
