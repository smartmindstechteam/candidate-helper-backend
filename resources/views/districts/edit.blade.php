@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit District</h1>
    <form action="{{ route('districts.update', $district->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Region</label>
            <select name="region_id" class="form-control" required>
                @foreach($regions as $region)
                    <option value="{{ $region->id }}" {{ $district->region_id == $region->id ? 'selected' : '' }}>
                        {{ $region->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $district->name) }}" required>
        </div>
        <div class="form-group">
            <label>Latitude</label>
            <input type="number" step="0.0000001" name="latitude" class="form-control" value="{{ old('latitude', $district->latitude) }}">
        </div>
        <div class="form-group">
            <label>Longitude</label>
            <input type="number" step="0.0000001" name="longitude" class="form-control" value="{{ old('longitude', $district->longitude) }}">
        </div>
        <div class="form-group">
            <label>Boundary (GeoJSON)</label>
            <textarea name="boundary" class="form-control">{{ old('boundary', $district->boundary ? json_encode($district->boundary) : '') }}</textarea>
        </div>
        <button class="btn btn-success mt-2">Update</button>
    </form>
</div>
@endsection
