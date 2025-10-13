<?php

namespace App\Http\Controllers;

use App\Models\PollingStation;
use App\Models\District;
use Illuminate\Http\Request;

class PollingStationController extends Controller
{
    public function index()
    {
        $pollingStations = PollingStation::with('district')->paginate(10);
        return view('polling_stations.index', compact('pollingStations'));
    }

    public function create()
    {
        $districts = District::all();
        return view('polling_stations.create', compact('districts'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'district_id' => 'required|exists:districts,id',
            'name' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        PollingStation::create($data);

        return redirect()->route('polling_stations.index')->with('success', 'Polling station created successfully.');
    }

    public function show(PollingStation $polling_station)
    {
        return view('polling_stations.show', compact('polling_station'));
    }

    public function edit(PollingStation $polling_station)
    {
        $districts = District::all();
        return view('polling_stations.edit', compact('polling_station', 'districts'));
    }

    public function update(Request $request, PollingStation $polling_station)
    {
        $data = $request->validate([
            'district_id' => 'required|exists:districts,id',
            'name' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $polling_station->update($data);

        return redirect()->route('polling_stations.index')->with('success', 'Polling station updated successfully.');
    }

    public function destroy(PollingStation $polling_station)
    {
        $polling_station->delete();

        return redirect()->route('polling_stations.index')->with('success', 'Polling station deleted successfully.');
    }
}
