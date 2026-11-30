@extends('layout')
@section('title', $city['name'])
@section('content')
    <a href="{{ route('cities.index') }}">Vissza a településekhez</a>
    <div class="heading">
        <h1>{{ $city['name'] }}</h1>
        @if(session()->has('api_token'))
            <div class="actions">
                <a class="button secondary" href="{{ route('cities.edit', $city['id']) }}">Szerkesztés</a>
                <a class="danger-link" href="{{ route('cities.delete', $city['id']) }}">Törlés</a>
            </div>
        @endif
    </div>
    <dl>
        <dt>Irányítószám</dt>
        <dd>{{ $city['zip_code'] }}</dd>
        <dt>Vármegye</dt>
        <dd>
            @if(isset($city['county']))
                <a href="{{ route('counties.show', $city['county']['id']) }}">{{ $city['county']['name'] }}</a>
            @else
                —
            @endif
        </dd>
        <dt>Lakosság</dt>
        <dd>{{ isset($city['population']) ? number_format($city['population'], 0, ',', ' ').' fő' : '—' }}</dd>
    </dl>
@endsection
