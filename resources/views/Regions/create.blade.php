@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Add Region</h1>
    <form action="{{ route('regions.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Latitude</label>
            <input type="number" step="0.0000001" name="latitude" class="form-control">
        </div>
        <div class="form-group">
            <label>Longitude</label>
            <input type="number" step="0.0000001" name="longitude" class="form-control">
        </div>
        <div class="form-group">
            <label>Boundary (GeoJSON)</label>
            <textarea name="boundary" class="form-control"></textarea>
        </div>
        <button class="btn btn-success mt-2">Save</button>
    </form>
</div>
@endsection
