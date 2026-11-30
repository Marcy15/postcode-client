@extends('layout')
@section('title', 'Települések')
@section('content')
    <div class="heading">
        <h1>Települések</h1>
        @if(session()->has('api_token'))
            <a class="button" href="{{ route('cities.create') }}">Új település</a>
        @endif
    </div>
    <form class="filters" method="get" action="{{ route('cities.index') }}">
        <label>Település neve
            <input name="needle" maxlength="100" value="{{ $filters['needle'] ?? '' }}">
        </label>
        <label>Vármegye
            <select name="county">
                <option value="">Összes vármegye</option>
                @foreach($counties as $county)
                    <option value="{{ $county['id'] }}" @selected((string) ($filters['county'] ?? '') === (string) $county['id'])>{{ $county['name'] }}</option>
                @endforeach
            </select>
        </label>
        <button type="submit">Keresés</button>
        @if(isset($filters['needle']) || isset($filters['county']))
            <a href="{{ route('cities.index') }}">Szűrés törlése</a>
        @endif
    </form>
    @include('cities.table')
@endsection
