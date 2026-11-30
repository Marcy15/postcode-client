@if($cities)
    <p class="table-count">{{ number_format(count($cities), 0, ',', ' ') }} település</p>
    <div class="table-wrap">
        <table class="city-table">
            <thead>
                <tr><th scope="col">Irányítószám</th><th scope="col">Település</th><th scope="col">Vármegye</th><th scope="col">Lakosság</th></tr>
            </thead>
            <tbody>
                @foreach($cities as $city)
                    <tr>
                        <td>{{ $city['zip_code'] }}</td>
                        <td><a href="{{ route('cities.show', $city['id']) }}">{{ $city['name'] }}</a></td>
                        <td>{{ $city['county']['name'] ?? '—' }}</td>
                        <td>{{ isset($city['population']) ? number_format($city['population'], 0, ',', ' ').' fő' : '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <p class="empty">Nincs találat.</p>
@endif
