@extends('layout')
@section('title', 'Felhasználók')
@section('content')
    <h1>Felhasználók</h1>
    @if($users)
        <table>
            <thead><tr><th scope="col">Azonosító</th><th scope="col">E-mail-cím</th></tr></thead>
            <tbody>
                @foreach($users as $user)
                    <tr><td>{{ $user['id'] }}</td><td>{{ $user['email'] }}</td></tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Nincsenek felhasználók.</p>
    @endif
@endsection
