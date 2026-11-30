@extends('layout')
@section('title', 'Kezdőlap')
@section('content')
    <h1>Irányítószámok és települések</h1>

    <form class="home-search" method="get" action="{{ route('cities.index') }}">
        <label for="home-needle">Település neve</label>
        <div class="search-row">
            <input id="home-needle" name="needle" maxlength="100" placeholder="Pl. Vác" required>
            <button type="submit">Keresés</button>
        </div>
    </form>
    <h2>Böngészés</h2>
    <ul class="home-links">
        <li><a href="{{ route('cities.index') }}">Települések</a></li>
        <li><a href="{{ route('counties.index') }}">Vármegyék</a></li>
    </ul>
@endsection
