@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Region</h1>
    <form action="{{ route('regions.update', $region->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $region->name) }}" required>
        </div>
        <div class="form-group">
            <label>Latitude</label>
            <input type="number" step="0.0000001" name="latitude" class="form-control" value="{{ old('latitude', $region->latitude) }}">
        </div>
        <div class="form-group">
            <label>Longitude</label>
            <input type="number" step="0.0000001" name="longitude" class="form-control" value="{{ old('longitude', $region->longitude) }}">
        </div>
        <div class="form-group">
            <label>Boundary (GeoJSON)</label>
            <textarea name="boundary" class="form-control">{{ old('boundary', $region->boundary ? json_encode($region->boundary) : '') }}</textarea>
        </div>
        <button class="btn btn-success mt-2">Update</button>
    </form>
</div>
@endsection
