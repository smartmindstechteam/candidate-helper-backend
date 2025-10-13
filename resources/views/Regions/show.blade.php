@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Region Details</h1>
    <p><strong>Name:</strong> {{ $region->name }}</p>
    <p><strong>Latitude:</strong> {{ $region->latitude }}</p>
    <p><strong>Longitude:</strong> {{ $region->longitude }}</p>
    <p><strong>Boundary:</strong> <pre>{{ json_encode($region->boundary, JSON_PRETTY_PRINT) }}</pre></p>

    <a href="{{ route('regions.index') }}" class="btn btn-secondary mt-2">Back</a>
</div>
@endsection
