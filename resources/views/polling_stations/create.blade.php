@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Add Polling Station</h1>
    <form action="{{ route('polling_stations.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>District</label>
            <select name="district_id" class="form-control" required>
                @foreach($districts as $district)
                    <option value="{{ $district->id }}">{{ $district->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group mt-2">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group mt-2">
            <label>Latitude</label>
            <input type="number" name="latitude" step="0.0000001" class="form-control" required>
        </div>
        <div class="form-group mt-2">
            <label>Longitude</label>
            <input type="number" name="longitude" step="0.0000001" class="form-control" required>
        </div>
        <button class="btn btn-success mt-3">Save</button>
    </form>
</div>
@endsection
