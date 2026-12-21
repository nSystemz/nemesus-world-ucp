{{-- Zusatzplaetze und Boost eines Accounts ($u) --}}
<li class="list-group-item">
    <b>Zusätzliche Hausplätze</b> <a class="float-right">{{ $u->houseslots }}</a>
</li>
<li class="list-group-item">
    <b>Zusätzliche Fahrzeugplätze</b> <a class="float-right">{{ $u->vehicleslots }}</a>
</li>
<li class="list-group-item">
    <b>EP-Boost</b> <a class="float-right">@if ($u->epboost > time()) bis {{ datum($u->epboost) }} @else Nicht aktiv @endif</a>
</li>
