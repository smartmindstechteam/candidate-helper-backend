@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Polling Station</h1>
    <form action="{{ route('polling_stations.update', $polling_station->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>District</label>
            <select name="district_id" class="form-control" required>
                @foreach($districts as $district)
                    <option value="{{ $district->id }}" {{ $polling_station->district_id == $district->id ? 'selected' : '' }}>
                        {{ $district->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group mt-2">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $polling_station->name) }}" required>
        </div>
        <div class="form-group mt-2">
            <label>Latitude</label>
            <input type="number" name="latitude" step="0.0000001" class="form-control" value="{{ old('latitude', $polling_station->latitude) }}" required>
        </div>
        <div class="form-group mt-2">
            <label>Longitude</label>
            <input type="number" name="longitude" step="0.0000001" class="form-control" value="{{ old('longitude', $polling_station->longitude) }}" required>
        </div>
        <button class="btn btn-success mt-3">Update</button>
    </form>
</div>
@endsection
