@extends('layout')
@section('title', $county['name'])
@section('content')
    <a href="{{ route('counties.index') }}">Vissza a vármegyékhez</a>
    <div class="heading">
        <h1>{{ $county['name'] }}</h1>
        @if(session()->has('api_token'))
            <div class="actions">
                <a class="button secondary" href="{{ route('counties.edit', $county['id']) }}">Szerkesztés</a>
                <a class="danger-link" href="{{ route('counties.delete', $county['id']) }}">Törlés</a>
            </div>
        @endif
    </div>
    @if(in_array(strtolower(parse_url($county['badge_url'] ?? '', PHP_URL_SCHEME) ?? ''), ['http', 'https'], true))
        <p><a href="{{ $county['badge_url'] }}" rel="noreferrer">Címer megtekintése</a></p>
    @else
        <p>Nincs címer.</p>
    @endif
    <h2>A vármegye települései</h2>
    @include('cities.table')
@endsection
