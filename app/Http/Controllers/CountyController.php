<?php

namespace App\Http\Controllers;

use App\Services\PostApi;
use Illuminate\Http\Request;

class CountyController extends Controller
{
    public function __construct(private PostApi $api)
    {
    }

    public function index(Request $request)
    {
        $filters = $request->validate(['needle' => 'nullable|string|max:100']);
        $counties = $this->api->request('GET', '/counties', 'counties', $filters);

        return view('counties.index', ['counties' => $counties, 'needle' => $filters['needle'] ?? '']);
    }

    public function show(int $county)
    {
        return view('counties.show', [
            'county' => $this->api->request('GET', "/counties/$county", 'county'),
            'cities' => $this->api->request('GET', "/counties/$county/cities", 'cities'),
        ]);
    }

    public function create()
    {
        return view('counties.form', ['county' => null]);
    }

    public function edit(int $county)
    {
        return view('counties.form', ['county' => $this->api->request('GET', "/counties/$county", 'county')]);
    }

    public function store(Request $request)
    {
        $county = $this->api->request('POST', '/counties', 'county', $this->validateCounty($request), $request->session()->get('api_token'));

        return redirect()->route('counties.show', $county['id'])->with('success', 'Vármegye hozzáadva.');
    }

    public function update(Request $request, int $county)
    {
        $this->api->request('PUT', "/counties/$county", 'county', $this->validateCounty($request), $request->session()->get('api_token'));

        return redirect()->route('counties.show', $county)->with('success', 'Módosítások mentve.');
    }

    public function confirmDelete(int $county)
    {
        $record = $this->api->request('GET', "/counties/$county", 'county');
        $cities = $this->api->request('GET', "/counties/$county/cities", 'cities');

        return view('delete', ['record' => $record, 'resource' => 'counties', 'cityCount' => count($cities)]);
    }

    public function destroy(Request $request, int $county)
    {
        $this->api->request('DELETE', "/counties/$county", 'id', token: $request->session()->get('api_token'));

        return redirect()->route('counties.index')->with('success', 'A vármegye törölve.');
    }

    private function validateCounty(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|min:3|max:50',
            'badge_url' => 'required|url|max:255',
        ]);
    }
}
