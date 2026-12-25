{{-- Telefon, Punkte und Zustand eines Charakters ($c) --}}
@if (strlen((string) $c->lastsmartphone) > 3)
<li class="list-group-item">
    <b>{{ __('Telefonnummer') }}</b> <a class="float-right">{{ $c->lastsmartphone }}</a>
</li>
@endif
<li class="list-group-item">
    <b>{{ __('Punkte in SA') }}</b> <a class="float-right">{{ $c->sapoints }}/10</a>
</li>
@if ($c->arrested > 0)
<li class="list-group-item">
    <b>{{ __('Verhaftungen') }}</b> <a class="float-right">{{ $c->arrested }}</a>
</li>
@endif
<li class="list-group-item">
    @foreach ([['Gesundheit', 'fa-heart', 'nw-rot', $c->health], ['Hunger', 'fa-utensils', 'nw-orange', $c->hunger], ['Durst', 'fa-tint', '', $c->thirst]] as [$titel, $symbol, $farbe, $wert])
    @php $titel = __($titel); $wert = max(0, min(100, (int) $wert)); @endphp
    <div class="{{ $loop->first ? '' : 'mt-2' }}">
        <i class="fas {{ $symbol }} mr-1"></i>{{ $titel }}: {{ $wert }}%
        <div class="progress progress-sm mt-1">
            <div class="progress-bar {{ $farbe }}" role="progressbar" aria-label="{{ $titel }}" aria-valuenow="{{ $wert }}" aria-valuemin="0" aria-valuemax="100" style="width: {{ $wert }}%"></div>
        </div>
    </div>
    @endforeach
    @if ($c->death)
    <p class="mt-2 mb-0" style="color:red">{{ __('Der Charakter ist gerade bewusstlos.') }}</p>
    @elseif ($c->disease > 0)
    <p class="mt-2 mb-0" style="color:red">{{ __('Der Charakter ist krank.') }}</p>
    @endif
</li>
