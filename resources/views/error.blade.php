@extends('layout')
@section('title', 'Hiba')
@section('content')
    <h1>{{ $status === 404 ? 'Nem található' : 'Hiba történt' }}</h1>
    <p>{{ $message }}</p>
    @if($checkResult)
        <p>Mielőtt újra próbálkozol, nézd meg a listán, hogy sikerült-e a módosítás.</p>
    @endif
    <a href="{{ route('home') }}">Vissza a kezdőlapra</a>
@endsection
