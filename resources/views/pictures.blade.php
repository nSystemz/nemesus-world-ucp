@extends('layouts.master')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-12 mt-1">
        <div class="card card-primary card-outline">
            <div class="card-header">{{ __('Meine Bilder') }}</div>
            <div class="card-body">
                @include("layouts.template-parts.alert")
                @if (count($pictures))
                <div class="nw-galerie">
                    @foreach ($pictures as $data)
                    <figure>
                        <a href="{{ $data->screenshot }}" target="_blank" rel="noopener"><img src="{{ $data->screenshot }}" alt="{{ $data->screenname }}" loading="lazy" onerror="this.onerror=null;this.src='/images/portrait.svg'"></a>
                        <figcaption>{{ datum($data->timestamp) }}</figcaption>
                    </figure>
                    @endforeach
                </div>
                @else
                <p class="nw-leer">{{ __('Du hast im Spiel noch keine Bilder aufgenommen.') }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
