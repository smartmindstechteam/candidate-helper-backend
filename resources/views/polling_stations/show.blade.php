@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Polling Station Details</h1>

    <p><strong>Name:</strong> {{ $polling_station->name }}</p>
    <p><strong>District:</strong> {{ $polling_station->district->name ?? 'N/A' }}</p>
    <p><strong>Latitude:</strong> {{ $polling_station->latitude }}</p>
    <p><strong>Longitude:</strong> {{ $polling_station->longitude }}</p>

    <a href="{{ route('polling_stations.index') }}" class="btn btn-secondary mt-2">Back</a>
</div>
@endsection
