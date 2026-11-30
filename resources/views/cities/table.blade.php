@if($cities)
    <p class="table-count">{{ number_format(count($cities), 0, ',', ' ') }} település</p>
    <div class="table-wrap">
        <table class="city-table">
            <thead>
                <tr>
                    <th scope="col">Település</th>
                    <th scope="col" class="zip">Irányítószám</th>
                    <th scope="col">Vármegye</th>
                    <th scope="col" class="number">Lakosság</th>
                    <th scope="col" class="table-action">Adatlap</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cities as $city)
                    <tr>
                        <td>{{ $city['name'] }}</td>
                        <td>{{ $city['zip_code'] }}</td>
                        <td>{{ $city['county']['name'] ?? '—' }}</td>
                        <td class="number">{{ isset($city['population']) ? number_format($city['population'], 0, ',', ' ').' fő' : '—' }}</td>
                        <td class="table-action"><a href="{{ route('cities.show', $city['id']) }}">Megnyitás</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <p class="empty">Nincs találat.</p>
@endif
