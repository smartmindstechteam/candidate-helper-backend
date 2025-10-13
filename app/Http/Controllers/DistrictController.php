<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Region;
use Illuminate\Http\Request;

class DistrictController extends Controller
{
    public function index()
    {
        $districts = District::with('region')->paginate(10);
        return view('districts.index', compact('districts'));
    }

    public function create()
    {
        $regions = Region::all();
        return view('districts.create', compact('regions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'region_id' => 'required|exists:regions,id',
            'name' => 'required|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'boundary' => 'nullable|json',
        ]);

        District::create($data);

        return redirect()->route('districts.index')->with('success', 'District created successfully');
    }

    public function show(District $district)
    {
        return view('districts.show', compact('district'));
    }

    public function edit(District $district)
    {
        $regions = Region::all();
        return view('districts.edit', compact('district', 'regions'));
    }

    public function update(Request $request, District $district)
    {
        $data = $request->validate([
            'region_id' => 'required|exists:regions,id',
            'name' => 'required|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'boundary' => 'nullable|json',
        ]);

        $district->update($data);

        return redirect()->route('districts.index')->with('success', 'District updated successfully');
    }

    public function destroy(District $district)
    {
        $district->delete();
        return redirect()->route('districts.index')->with('success', 'District deleted successfully');
    }
}
