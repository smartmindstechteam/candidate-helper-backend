@extends('layouts.app')

@section('content')
<div class="container">
    <h1>District Details</h1>
    <p><strong>Name:</strong> {{ $district->name }}</p>
    <p><strong>Region:</strong> {{ $district->region->name }}</p>
    <p><strong>Latitude:</strong> {{ $district->latitude }}</p>
    <p><strong>Longitude:</strong> {{ $district->longitude }}</p>
    <p><strong>Boundary:</strong> <pre>{{ json_encode($district->boundary, JSON_PRETTY_PRINT) }}</pre></p>

    <a href="{{ route('districts.index') }}" class="btn btn-secondary mt-2">Back</a>
</div>
@endsection
