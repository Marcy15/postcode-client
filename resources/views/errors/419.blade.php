@extends('layout')
@section('title', 'Lejárt űrlap')
@section('content')
    <h1>Az űrlap lejárt</h1>
    <p>Frissítsd az oldalt, és próbáld újra.</p>
    <a href="{{ route('home') }}">Vissza a kezdőlapra</a>
@endsection
