@extends('layout')
@section('title', $county ? 'Vármegye szerkesztése' : 'Új vármegye')
@section('content')
    <h1>@yield('title')</h1>
    <form class="form" method="post" action="{{ $county ? route('counties.update', $county['id']) : route('counties.store') }}">
        @csrf
        @if($county)
            @method('PUT')
        @endif
        <label>Név
            <input name="name" value="{{ old('name', $county['name'] ?? '') }}" required minlength="3" maxlength="50">
        </label>
        <label>Címer linkje
            <input name="badge_url" type="url" value="{{ old('badge_url', $county['badge_url'] ?? '') }}" required maxlength="255">
        </label>
        <div class="actions">
            <button type="submit">Mentés</button>
            <a href="{{ $county ? route('counties.show', $county['id']) : route('counties.index') }}">Mégse</a>
        </div>
    </form>
@endsection
