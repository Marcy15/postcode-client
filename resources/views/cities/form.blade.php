@extends('layout')
@section('title', $city ? 'Település szerkesztése' : 'Új település')
@section('content')
    <h1>@yield('title')</h1>
    @if(!$counties)
        <p>Nincs még vármegye. <a href="{{ route('counties.create') }}">Új vármegye</a></p>
    @else
        <form class="form" method="post" action="{{ $city ? route('cities.update', $city['id']) : route('cities.store') }}">
            @csrf
            @if($city)
                @method('PUT')
            @endif
            <label>Név
                <input name="name" value="{{ old('name', $city['name'] ?? '') }}" required minlength="3" maxlength="50">
            </label>
            <label>Irányítószám
                <input name="zip_code" inputmode="numeric" pattern="[1-9][0-9]{3}" maxlength="4" value="{{ old('zip_code', $city['zip_code'] ?? '') }}" required>
            </label>
            <label>Vármegye
                <select name="county_id" required>
                    <option value="">Válassz vármegyét</option>
                    @foreach($counties as $county)
                        <option value="{{ $county['id'] }}" @selected((string) old('county_id', $city['county_id'] ?? '') === (string) $county['id'])>{{ $county['name'] }}</option>
                    @endforeach
                </select>
            </label>
            <label>Lakosság (fő)
                <input name="population" type="number" min="0" step="1" value="{{ old('population', $city['population'] ?? '') }}" required>
            </label>
            <div class="actions">
                <button type="submit">Mentés</button>
                <a href="{{ $city ? route('cities.show', $city['id']) : route('cities.index') }}">Mégse</a>
            </div>
        </form>
    @endif
@endsection
