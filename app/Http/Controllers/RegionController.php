<?php

namespace App\Http\Controllers;

use App\Models\Region;
use Illuminate\Http\Request;

class RegionController extends Controller
{
    public function index()
    {
        $regions = Region::paginate(10);
        return view('regions.index', compact('regions'));
    }

    public function create()
    {
        return view('regions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|unique:regions,name',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'boundary' => 'nullable|json',
        ]);

        Region::create($data);

        return redirect()->route('regions.index')->with('success', 'Region created successfully');
    }

    public function show(Region $region)
    {
        return view('regions.show', compact('region'));
    }

    public function edit(Region $region)
    {
        return view('regions.edit', compact('region'));
    }

    public function update(Request $request, Region $region)
    {
        $data = $request->validate([
            'name' => 'required|string|unique:regions,name,' . $region->id,
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'boundary' => 'nullable|json',
        ]);

        $region->update($data);

        return redirect()->route('regions.index')->with('success', 'Region updated successfully');
    }

    public function destroy(Region $region)
    {
        $region->delete();
        return redirect()->route('regions.index')->with('success', 'Region deleted successfully');
    }
}
