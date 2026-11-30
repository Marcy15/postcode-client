@extends('layout')
@section('title', 'Bejelentkezés')
@section('content')
    <h1>Bejelentkezés</h1>

    <form method="post" action="{{ route('login.submit') }}" class="form">
        @csrf
        <label>E-mail-cím
            <input name="email" type="email" autocomplete="username" maxlength="255" value="{{ old('email') }}" required>
        </label>
        <label>Jelszó
            <input name="password" type="password" autocomplete="current-password" required>
        </label>
        <div><button type="submit">Bejelentkezés</button></div>
    </form>
@endsection
