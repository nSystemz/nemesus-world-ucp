{{-- Zusatzplaetze und Boost eines Accounts ($u) --}}
<li class="list-group-item">
    <b>{{ __('Zusätzliche Hausplätze') }}</b> <a class="float-right">{{ $u->houseslots }}</a>
</li>
<li class="list-group-item">
    <b>{{ __('Zusätzliche Fahrzeugplätze') }}</b> <a class="float-right">{{ $u->vehicleslots }}</a>
</li>
<li class="list-group-item">
    <b>{{ __('EP-Boost') }}</b> <a class="float-right">@if ($u->epboost > time()) {{ __('bis') }} {{ datum($u->epboost) }} @else {{ __('Nicht aktiv') }} @endif</a>
</li>
