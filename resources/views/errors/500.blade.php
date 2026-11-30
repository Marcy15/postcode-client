@extends('layout')
@section('title', 'Szerverhiba')
@section('content')
    <h1>Szerverhiba</h1>
    <p>Próbáld újra később.</p>
    <a href="{{ route('home') }}">Vissza a kezdőlapra</a>
@endsection
