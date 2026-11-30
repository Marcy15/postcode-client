@extends('layout')
@section('title', 'Törlés')
@section('content')
    <h1>Törlés</h1>
    <p>Biztosan törlöd? <strong>{{ $record['name'] }}</strong></p>
    @if($resource === 'counties')
        <p class="notice error">A vármegyével együtt {{ $cityCount }} település is törlődik.</p>
    @endif
    <form method="post" action="{{ route($resource.'.destroy', $record['id']) }}" class="actions">
        @csrf
        @method('DELETE')
        <button type="submit" class="danger">Végleges törlés</button>
        <a href="{{ route($resource.'.show', $record['id']) }}">Mégse</a>
    </form>
@endsection
