@extends('layout')
@section('title', 'Vármegyék')
@section('content')
    <div class="heading">
        <h1>Vármegyék</h1>
        @if(session()->has('api_token'))
            <a class="button" href="{{ route('counties.create') }}">Új vármegye</a>
        @endif
    </div>
    <form class="filters" method="get" action="{{ route('counties.index') }}">
        <label>Vármegye neve
            <input name="needle" maxlength="100" value="{{ $needle }}" placeholder="Pl. Pest">
        </label>
        <button type="submit">Keresés</button>
        @if($needle !== '')
            <a href="{{ route('counties.index') }}">Szűrés törlése</a>
        @endif
    </form>
    @if($counties)
        <p class="table-count">{{ count($counties) }} vármegye</p>
        <div class="table-wrap">
            <table class="county-table">
                <thead>
                    <tr><th scope="col">Vármegye</th><th scope="col" class="table-action">Adatlap</th></tr>
                </thead>
                <tbody>
                    @foreach($counties as $county)
                        <tr>
                            <td>{{ $county['name'] }}</td>
                            <td class="table-action"><a href="{{ route('counties.show', $county['id']) }}">Megnyitás</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="empty">Nincs találat.</p>
    @endif
@endsection
