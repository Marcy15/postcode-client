<?php

namespace App\Http\Controllers;

use App\Services\PostApi;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function __construct(private PostApi $api)
    {
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'needle' => 'nullable|string|max:100',
            'county' => 'nullable|integer|min:1',
        ]);

        return view('cities.index', [
            'cities' => $this->api->request('GET', '/cities', 'cities', array_filter($filters, fn ($value) => $value !== null)),
            'counties' => $this->api->request('GET', '/counties', 'counties'),
            'filters' => $filters,
        ]);
    }

    public function show(int $city)
    {
        return view('cities.show', ['city' => $this->api->request('GET', "/cities/$city", 'city')]);
    }

    public function create()
    {
        return view('cities.form', [
            'city' => null,
            'counties' => $this->api->request('GET', '/counties', 'counties'),
        ]);
    }

    public function edit(int $city)
    {
        return view('cities.form', [
            'city' => $this->api->request('GET', "/cities/$city", 'city'),
            'counties' => $this->api->request('GET', '/counties', 'counties'),
        ]);
    }

    public function store(Request $request)
    {
        $city = $this->api->request('POST', '/cities', 'city', $this->validateCity($request), $request->session()->get('api_token'));

        return redirect()->route('cities.show', $city['id'])->with('success', 'Település hozzáadva.');
    }

    public function update(Request $request, int $city)
    {
        $this->api->request('PUT', "/cities/$city", 'city', $this->validateCity($request), $request->session()->get('api_token'));

        return redirect()->route('cities.show', $city)->with('success', 'Módosítások mentve.');
    }

    public function confirmDelete(int $city)
    {
        $record = $this->api->request('GET', "/cities/$city", 'city');

        return view('delete', ['record' => $record, 'resource' => 'cities']);
    }

    public function destroy(Request $request, int $city)
    {
        $this->api->request('DELETE', "/cities/$city", 'id', token: $request->session()->get('api_token'));

        return redirect()->route('cities.index')->with('success', 'A település törölve.');
    }

    private function validateCity(Request $request): array
    {
        return $request->validate([
            'zip_code' => 'required|integer|digits:4',
            'name' => 'required|string|min:3|max:50',
            'county_id' => 'required|integer|min:1',
            'population' => 'required|integer|min:0',
        ]);
    }
}
